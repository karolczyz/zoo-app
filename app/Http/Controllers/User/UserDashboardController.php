<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;

class UserDashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $userId = Auth::id();

        if (!$userId) {
            return redirect()->route('auth.login');
        }

        $upcomingReservations = Reservation::with('joinedGroupReservation.guide')
            ->where('user_id', $userId)
            ->where('visit_date', '>=', Carbon::today())
            ->where('status', '!=', 'cancelled')
            ->orderBy('visit_date')
            ->take(3)
            ->get();

        $activeOrders = Order::where('user_id', $userId)
            ->where(function($query) {
                $query->where('payment_status', 'paid')
                      ->orWhere('payment_status', 'pending');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $orderIds = $activeOrders->pluck('id')->toArray();
        $activeTickets = OrderItem::with(['order', 'ticketType'])
            ->whereIn('order_id', $orderIds)
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        $statistics = [
            'total_reservations' => Reservation::where('user_id', $userId)->count(),
            'active_reservations' => Reservation::where('user_id', $userId)
                ->where('visit_date', '>=', Carbon::today())
                ->where('status', '!=', 'cancelled')
                ->count(),
            'total_tickets' => OrderItem::whereIn('order_id',
                Order::where('user_id', $userId)->pluck('id')
            )->count(),
            'active_tickets' => OrderItem::whereIn('order_id',
                Order::where('user_id', $userId)
                    ->where(function($q) {
                        $q->where('payment_status', 'paid')
                          ->orWhere('payment_status', 'pending');
                    })
                    ->pluck('id')
            )->count(),
        ];

        return view('panels.user.dashboard', compact(
            'upcomingReservations',
            'activeTickets',
            'statistics'
        ));
    }
}
