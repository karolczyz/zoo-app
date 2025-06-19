<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\ApiErrorException;
use Stripe\Stripe;
use Stripe\StripeClient;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    protected $stripe;

    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
        $this->stripe = new StripeClient(config('services.stripe.secret'));
    }

    public function checkoutReservation(Reservation $reservation)
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        if ($reservation->payment_status === 'paid') {
            return redirect()->route('payment.reservation.success', ['reservation' => $reservation->id]);
        }

        if ($reservation->total_price <= 0) {
            Log::error('Próba płatności za rezerwację z zerową kwotą.', ['reservation_id' => $reservation->id]);
            return redirect()->route('home')->with('error', 'Błąd w kwocie rezerwacji.');
        }

        $amount = (int) round($reservation->total_price * 100);

        $sessionKey = 'temp_reservation_ticket_details_' . $reservation->id;
        $selectedTicketsDetails = session($sessionKey, []);

        $tickets_json_for_stripe = null;
        if (!empty($selectedTicketsDetails)) {
            $encodedJson = json_encode($selectedTicketsDetails);
            if (strlen($encodedJson) <= 480) {
                $tickets_json_for_stripe = $encodedJson;
            } else {
                Log::warning('Dane biletów za duże dla metadanych Stripe', ['reservation_id' => $reservation->id]);
            }
        }

        $metadata = [
            'reservation_id' => (string)$reservation->id,
            'user_id' => (string)Auth::id(),
            'type' => 'reservation',
        ];

        if ($tickets_json_for_stripe) {
            $metadata['selected_tickets_json'] = $tickets_json_for_stripe;
        }

        try {
            $session = $this->stripe->checkout->sessions->create([
                'payment_method_types' => ['card', 'p24'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'pln',
                        'product_data' => [
                            'name' => 'Rezerwacja #' . $reservation->id,
                            'description' => 'Wizyta w dniu ' . $reservation->visit_date->format('d.m.Y'),
                        ],
                        'unit_amount' => $amount,
                    ],
                    'quantity' => 1,
                ]],
                'customer_email' => Auth::user()->email,
                'mode' => 'payment',
                'success_url' => route('payment.reservation.success', ['reservation' => $reservation->id, 'session_id' => '{CHECKOUT_SESSION_ID}']),
                'cancel_url' => route('payment.reservation.cancel', ['reservation' => $reservation->id]),
                'metadata' => $metadata,
                'payment_intent_data' => ['metadata' => $metadata],
                'client_reference_id' => 'res_' . $reservation->id,
            ]);

            $reservation->stripe_session_id = $session->id;
            $reservation->save();

            return redirect($session->url);
        } catch (ApiErrorException $e) {
            Log::error('Błąd API Stripe (rezerwacja)', ['error' => $e->getMessage(), 'reservation_id' => $reservation->id]);
            return redirect()->route('payment.error')->with('error', 'Błąd inicjowania płatności: ' . $e->getMessage());
        } catch (\Exception $e) {
            Log::error('Ogólny błąd (rezerwacja)', ['error' => $e->getMessage(), 'reservation_id' => $reservation->id]);
            return redirect()->route('payment.error')->with('error', 'Nieoczekiwany błąd.');
        }
    }

    public function reservationSuccess(Request $request, Reservation $reservation)
    {
        $sessionId = $request->query('session_id');

        if (empty($sessionId)) {
            return redirect()->route('reservations.confirmation', ['reservation' => $reservation->id])
                ->with('error', 'Brak identyfikatora sesji płatności.');
        }

        if ($reservation->payment_status !== 'paid') {
            try {
                $session = $this->stripe->checkout->sessions->retrieve($sessionId);
                if ($session->payment_status === 'paid') {
                    $reservation->payment_status = 'paid';
                    $reservation->status = 'compleated';
                    $reservation->stripe_session_id = $sessionId;
                    $reservation->save();
                }
            } catch (\Exception $e) {
                Log::error('Błąd podczas weryfikacji płatności rezerwacji', [
                    'error' => $e->getMessage(),
                    'reservation_id' => $reservation->id
                ]);
            }
        }

        session(['payment_gateway_success' => true]);

        return redirect()->route('reservations.confirmation', ['reservation' => $reservation->id]);
    }

    public function reservationCancel(Reservation $reservation)
    {
        return redirect()->route('reservations.confirmation', ['reservation' => $reservation->id])
            ->with('warning', 'Płatność została anulowana. Możesz spróbować ponownie.');
    }

    public function checkoutTickets(Order $order)
    {
        if ($order->user_id && Auth::check() && $order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->payment_status === 'paid') {
            return redirect()->route('payment.tickets.success', ['order' => $order->id]);
        }

        try {
            $ticketsJson = null;
            if ($order->order_details) {
                $orderDetails = json_decode($order->order_details, true);
                if (isset($orderDetails['tickets'])) {
                    $ticketsJson = json_encode($orderDetails['tickets']);
                }
            }

            $metadata = [
                'order_id' => (string)$order->id,
                'user_id' => (string)($order->user_id ?? 'guest'),
                'type' => 'tickets',
            ];

            if ($ticketsJson && strlen($ticketsJson) <= 480) {
                $metadata['selected_tickets_json'] = $ticketsJson;
            }

            $session = $this->stripe->checkout->sessions->create([
                'payment_method_types' => ['card', 'p24'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'pln',
                        'product_data' => [
                            'name' => 'Bilety do Zoo',
                            'description' => 'Zamówienie biletów #' . $order->id,
                        ],
                        'unit_amount' => (int) ($order->total_amount * 100),
                    ],
                    'quantity' => 1,
                ]],
                'customer_email' => $order->email,
                'mode' => 'payment',
                'success_url' => route('payment.tickets.success', ['order' => $order->id, 'session_id' => '{CHECKOUT_SESSION_ID}']),
                'cancel_url' => route('payment.tickets.cancel', ['order' => $order->id]),
                'metadata' => $metadata,
                'payment_intent_data' => ['metadata' => $metadata],
                'client_reference_id' => 'order_' . $order->id,
            ]);

            $order->stripe_session_id = $session->id;
            $order->save();

            return redirect($session->url);
        } catch (\Exception $e) {
            Log::error('Błąd podczas tworzenia sesji płatności', ['error' => $e->getMessage(), 'order_id' => $order->id]);
            return redirect()->route('payment.error')->with('error', 'Wystąpił błąd podczas próby płatności: ' . $e->getMessage());
        }
    }

    public function ticketsSuccess(Request $request, Order $order)
    {
        $sessionId = $request->query('session_id');

        if ($order->payment_status !== 'paid') {
            try {
                $session = $this->stripe->checkout->sessions->retrieve($sessionId);
                if ($session->payment_status === 'paid') {
                    $order->payment_status = 'paid';
                    $order->stripe_session_id = $sessionId;
                    $order->save();
                }
            } catch (\Exception $e) {
                Log::error('Błąd podczas weryfikacji płatności', ['error' => $e->getMessage(), 'order_id' => $order->id]);
            }
        }

        session(['payment_gateway_success' => true]);

        return redirect()->route('tickets.order-confirmation', ['order' => $order->id]);
    }

    public function ticketsCancel(Order $order)
    {
        return redirect()->route('tickets.order-confirmation', ['order' => $order->id])
            ->with('warning', 'Płatność została anulowana. Możesz spróbować ponownie.');
    }

    public function error()
    {
        return view('payment.error');
    }
}
