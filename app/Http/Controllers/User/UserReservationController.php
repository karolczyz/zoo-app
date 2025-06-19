<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class UserReservationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $upcomingReservations = $user->reservations()
            ->with(['joinedGroupReservation.guide'])
            ->where('visit_date', '>=', Carbon::today())
            ->where('status', '!=', 'cancelled')
            ->orderBy('visit_date')
            ->get();

        $pastReservations = $user->reservations()
            ->with(['joinedGroupReservation.guide'])
            ->where(function ($query) {
                $query->where('visit_date', '<', Carbon::today())
                    ->orWhere('status', 'cancelled');
            })
            ->orderByDesc('visit_date')
            ->get();

        return view('panels.user.reservations.index', compact(
            'upcomingReservations',
            'pastReservations'
        ));
    }

    public function show(Reservation $reservation)
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403, 'Brak uprawnień do wyświetlenia tej rezerwacji.');
        }

        $reservation->load(['joinedGroupReservation.guide', 'tickets.ticketType']);

        return view('panels.user.reservations.show', compact('reservation'));
    }

    public function cancel($reservationId)
    {
        $reservation = Reservation::findOrFail($reservationId);

        if ($reservation->user_id !== Auth::id()) {
            abort(403, 'Nie masz uprawnień do anulowania tej rezerwacji');
        }

        if ($reservation->status === 'cancelled') {
            return back()->with('error', 'Ta rezerwacja jest już anulowana.');
        }

        if ($reservation->visit_date->isPast()) {
            return back()->with('error', 'Nie można anulować rezerwacji po dacie wizyty.');
        }

        if (Carbon::now()->addHours(24)->isAfter($reservation->visit_date)) {
            return back()->with('error', 'Nie można anulować rezerwacji na mniej niż 24 godziny przed wizytą.');
        }

        $reservation->status = 'cancelled';
        $reservation->payment_status = 'cancelled';
        $reservation->save();

        return redirect()->route('user.reservations')->with('success', 'Rezerwacja została anulowana.');
    }
}
