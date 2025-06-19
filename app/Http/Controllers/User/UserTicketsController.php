<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class UserTicketsController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $orders = Order::where('user_id', $user->id)->pluck('id');

        $tickets = OrderItem::with(['order', 'ticketType'])
            ->whereIn('order_id', $orders)
            ->orderByDesc('created_at')
            ->get();


        $activeTickets = $tickets->filter(function($ticket) {
            return $ticket->order &&
                  ($ticket->order->payment_status === 'paid' || $ticket->order->payment_status === 'pending') &&
                  (!$ticket->order->visit_date || Carbon::parse($ticket->order->visit_date)->gte(Carbon::today()));
        });

        $expiredTickets = $tickets->filter(function($ticket) {
            return $ticket->order &&
                  ($ticket->order->payment_status === 'paid' &&
                   $ticket->order->visit_date &&
                   Carbon::parse($ticket->order->visit_date)->lt(Carbon::today()));
        });

        return view('panels.user.tickets.index', compact(
            'tickets',
            'activeTickets',
            'expiredTickets'
        ));
    }

    public function show($id)
    {
        $orderItem = OrderItem::with(['order.user', 'ticketType'])
            ->where('id', $id)
            ->first();

        if (!$orderItem) {
            abort(404, 'Bilet nie został znaleziony.');
        }

        if (!$orderItem->order) {
            Log::error('OrderItem o ID: ' . $id . ' nie ma powiązanego zamówienia');
            abort(404, 'Nie znaleziono zamówienia dla tego biletu.');
        }

        if ($orderItem->order->user_id !== Auth::id()) {
            abort(403, 'Brak uprawnień do wyświetlenia tego biletu.');
        }

        return view('panels.user.tickets.show', compact('orderItem'));
    }

    public function pay(OrderItem $orderItem)
    {
        if (!$orderItem->order || $orderItem->order->user_id !== Auth::id()) {
            abort(403, 'Brak uprawnień do opłacenia tego zamówienia.');
        }

        if ($orderItem->order->payment_status === 'paid') {
            return redirect()
                ->back()
                ->with('error', 'To zamówienie zostało już opłacone.');
        }

        return redirect()->route('payment.order', $orderItem->order_id);
    }

    public function cancel($id)
    {
        $orderItem = OrderItem::with('order')->findOrFail($id);

        if (!$orderItem->order || $orderItem->order->user_id !== Auth::id()) {
            abort(403, 'Brak uprawnień do anulowania tego biletu.');
        }

        if ($orderItem->order->payment_status === 'cancelled') {
            return redirect()
                ->back()
                ->with('error', 'Ten bilet został już anulowany.');
        }

        if ($orderItem->order->visit_date && Carbon::parse($orderItem->order->visit_date)->diffInHours(now()) <= 24) {
            return redirect()
                ->back()
                ->with('error', 'Nie można anulować biletu na mniej niż 24 godziny przed wizytą.');
        }

        $orderItem->order->update(['payment_status' => 'cancelled']);

        return redirect()
            ->route('user.tickets')
            ->with('success', 'Bilet został anulowany pomyślnie.');
    }
}
