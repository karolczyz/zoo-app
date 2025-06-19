<?php

namespace App\Http\Controllers;

use App\Http\Requests\Reservation\ReservationStoreRequest;
use App\Http\Requests\Ticket\StoreTicketRequest;
use App\Models\TicketType;
use App\Models\Reservation;
use App\Services\TicketService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReservationConfirmationMail;

class ReservationController extends Controller
{
    protected TicketService $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->middleware('auth');
        $this->ticketService = $ticketService;
    }

    public function showForm()
    {
        return view('reservations.form');
    }

    public function store(ReservationStoreRequest $request)
    {
        $validated = $request->validated();
        $reservation = new Reservation();
        $reservation->user_id = Auth::id();
        $reservation->visit_date = $validated['visit_date'];
        $reservation->group_size = $validated['group_size'];
        $reservation->guide_requested = $validated['guide_requested'] ?? false;
        $reservation->status = 'pending';
        $reservation->payment_status = 'pending';
        if (!empty($validated['joined_group_reservation_id'])) {
            $reservation->joined_group_reservation_id = $validated['joined_group_reservation_id'];
        }
        $reservation->save();
        session(['reservation_id' => $reservation->id]);
        return redirect()->route('reservations.tickets')
            ->with('success', 'Rezerwacja została utworzona. Teraz wybierz bilety dla grupy.');
    }

    public function showTickets()
    {
        $reservationId = session('reservation_id');
        if (!$reservationId) {
            return redirect()->route('reservations.form')->with('error', 'Najpierw musisz utworzyć rezerwację.');
        }
        $reservation = Reservation::find($reservationId);
        if (!$reservation || $reservation->user_id !== Auth::id()) {
            session()->forget('reservation_id');
            return redirect()->route('reservations.form')->with('error', 'Nieprawidłowa rezerwacja. Rozpocznij od nowa.');
        }
        if ($reservation->tickets()->exists() && $reservation->payment_status === 'paid') {
            return redirect()->route('reservations.confirmation', ['reservation' => $reservation->id])
                ->with('info', 'Ta rezerwacja ma już przypisane i opłacone bilety.');
        }
        $tickets = TicketType::all();
        return view('reservations.tickets', compact('tickets', 'reservation'));
    }

    public function storeTickets(StoreTicketRequest $request)
    {
        $reservationId = session('reservation_id');
        if (!$reservationId) {
            return redirect()->route('reservations.form')->with('error', 'Sesja rezerwacji wygasła. Rozpocznij od nowa.');
        }
        $reservation = Reservation::findOrFail($reservationId);
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        if (method_exists($request, 'validateTicketCount') && !$request->validateTicketCount($reservation)) {
            return redirect()->back()->withErrors(['error' => 'Łączna liczba biletów musi wynosić tyle samo co liczba osób w grupie (' . $reservation->group_size . ')!'])->withInput();
        } elseif (!method_exists($request, 'validateTicketCount')) {
            $validatedData = $request->validated();
            $totalQuantity = 0;
            if (isset($validatedData['tickets'])) {
                foreach ($validatedData['tickets'] as $ticketData) {
                    $totalQuantity += (int) $ticketData['quantity'];
                }
            }
            if ($totalQuantity !== $reservation->group_size) {
                 return redirect()->back()->withErrors(['error' => 'Łączna liczba biletów musi wynosić tyle samo co liczba osób w grupie (' . $reservation->group_size . '). Wybrano: ' . $totalQuantity])->withInput();
            }
        }

        $totalPrice = 0;
        $selectedTicketsDetails = [];
        $validatedTickets = $request->validated('tickets');

        foreach ($validatedTickets as $ticket) {
            if ($ticket['quantity'] > 0) {
                $ticketType = TicketType::findOrFail($ticket['type_id']);
                $totalPrice += $ticketType->price * $ticket['quantity'];
                $selectedTicketsDetails[] = [
                    'type_id' => $ticket['type_id'],
                    'quantity' => (int)$ticket['quantity'],
                    'price' => $ticketType->price
                ];
            }
        }
        if ($reservation->guide_requested) {
            $totalPrice += 50.00;
        }

        $reservation->total_price = $totalPrice;
        $reservation->save();

        session(['temp_reservation_ticket_details_' . $reservation->id => $selectedTicketsDetails]);

        return redirect()->route('checkout.reservation', ['reservation' => $reservation->id]);
    }

    public function showConfirmation(Request $request, $reservationId)
    {
        $reservation = Reservation::with(['tickets.ticketType'])->findOrFail($reservationId);
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        $reservation->refresh();

        $forceRefresh = $request->has('refresh') && $request->query('refresh') === 'true';

        if ($reservation->payment_status === 'paid' && $reservation->status === 'confirmed' && (!$reservation->qr_code || $forceRefresh)) {
            if (method_exists($reservation, 'generateQrCode')) {
                $reservation->generateQrCode();
            } else {
                $reservation->qr_code = Str::random(32);
                $reservation->save();
            }
        }

        if ($reservation->payment_status === 'paid' && $reservation->status === 'confirmed'
            && ($reservation->tickets->count() === 0 || $forceRefresh)) {
            $this->createTicketsForPaidReservation($reservation);
            $reservation->load('tickets.ticketType');

            Mail::to(Auth::user()->email)->send(new ReservationConfirmationMail($reservation));
        }

        $justReturnedFromPayment = $request->session()->has('payment_gateway_success');
        if ($justReturnedFromPayment) {
            $request->session()->flash('payment_gateway_success_displayed', true);
        }

        return view('reservations.confirmation', compact('reservation', 'justReturnedFromPayment'));
    }

    protected function createTicketsForPaidReservation(Reservation $reservation)
    {
        try {
            $savedTickets = session('temp_reservation_ticket_details_' . $reservation->id);

            if ($savedTickets) {
                DB::beginTransaction();

                Log::info('Tworzenie biletów dla opłaconej rezerwacji', [
                    'reservation_id' => $reservation->id,
                    'tickets' => $savedTickets
                ]);

                $ticketsCreated = $this->ticketService->createTicketsForReservation($reservation, $savedTickets);

                Log::info('Utworzono bilety dla rezerwacji', [
                    'reservation_id' => $reservation->id,
                    'tickets_created' => $ticketsCreated
                ]);

                DB::commit();
                session()->forget('temp_reservation_ticket_details_' . $reservation->id);
            } else {
                Log::warning('Nie można utworzyć biletów - brak danych w sesji', ['reservation_id' => $reservation->id]);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Błąd podczas tworzenia biletów', [
                'reservation_id' => $reservation->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}
