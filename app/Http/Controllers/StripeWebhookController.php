<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stripe\Exception\SignatureVerificationException;
use Stripe\Webhook;
use Stripe\Stripe;
use Illuminate\Routing\Controller;

class StripeWebhookController extends Controller
{
    public function handleStripeWebhook(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = config('services.stripe.webhook_secret');

        if (!$endpointSecret) {
            Log::error('Stripe webhook: Secret not configured');
            return response()->json(['error' => 'Webhook secret not configured'], 500);
        }

        try {
            $event = Webhook::constructEvent($payload, $sigHeader, $endpointSecret);

            Log::info('Stripe webhook received', [
                'type' => $event->type,
                'event_id' => $event->id
            ]);

            switch ($event->type) {
                case 'checkout.session.completed':
                    $this->handleCheckoutSessionCompleted($event->data->object);
                    break;
                case 'checkout.session.expired':
                    $this->handleExpiredPayment($event->data->object);
                    break;
                case 'checkout.session.async_payment_succeeded':
                    $this->handleSuccessfulPayment($event->data->object);
                    break;
                case 'checkout.session.async_payment_failed':
                    $this->handleFailedPayment($event->data->object);
                    break;
                default:
                    Log::info('Unhandled event type: ' . $event->type);
            }

            return response()->json(['status' => 'success']);

        } catch (SignatureVerificationException $e) {
            Log::error('Invalid signature: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid signature'], 400);
        } catch (\Exception $e) {
            Log::error('Webhook error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    protected function handleCheckoutSessionCompleted($session)
    {
        Log::info('Processing checkout.session.completed', [
            'session_id' => $session->id,
            'payment_status' => $session->payment_status
        ]);

        $metadata = [];
        if (isset($session->metadata) && !empty($session->metadata)) {
            $metadata = json_decode(json_encode($session->metadata), true);
            Log::info('Session metadata', ['metadata' => $metadata]);
        }

        if (empty($metadata)) {
            Log::warning('No metadata in session', ['session_id' => $session->id]);
            return;
        }

        try {
            DB::beginTransaction();

            if (isset($metadata['type'])) {
                if ($metadata['type'] === 'reservation' && isset($metadata['reservation_id'])) {
                    $reservationId = $metadata['reservation_id'];
                    Log::info('Processing reservation payment', ['reservation_id' => $reservationId]);

                    $reservation = Reservation::find($reservationId);

                    if ($reservation) {
                        if ($session->payment_status === 'paid') {
                            $reservation->payment_status = 'paid';
                            $reservation->status = 'confirmed';
                        } else {
                            $reservation->payment_status = $session->payment_status;
                        }

                        $reservation->stripe_session_id = $session->id;
                        $reservation->save();

                        Log::info('Reservation updated', [
                            'id' => $reservation->id,
                            'status' => $reservation->status,
                            'payment_status' => $reservation->payment_status
                        ]);
                    } else {
                        Log::warning('Reservation not found', ['id' => $reservationId]);
                    }

                } else if ($metadata['type'] === 'tickets' && isset($metadata['order_id'])) {
                    $orderId = $metadata['order_id'];
                    Log::info('Processing order payment', ['order_id' => $orderId]);

                    $order = Order::find($orderId);

                    if ($order) {
                        if ($session->payment_status === 'paid') {
                            $order->payment_status = 'paid';
                            $order->status = 'completed';
                        } else {
                            $order->payment_status = $session->payment_status;
                        }

                        $order->stripe_session_id = $session->id;
                        $order->save();

                        Log::info('Order updated', [
                            'id' => $order->id,
                            'status' => $order->status,
                            'payment_status' => $order->payment_status
                        ]);
                    } else {
                        Log::warning('Order not found', ['id' => $orderId]);
                    }
                }
            } else {
                Log::warning('Missing type in metadata', ['session_id' => $session->id]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error processing checkout session', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'session_id' => $session->id
            ]);
            throw $e;
        }
    }

    private function handleSuccessfulPayment($session)
    {
        $this->handleCheckoutSessionCompleted($session);
    }

    private function handleExpiredPayment($session)
    {
        try {
            DB::beginTransaction();

            $metadata = [];
            if (isset($session->metadata) && !empty($session->metadata)) {
                $metadata = json_decode(json_encode($session->metadata), true);
            }

            if (isset($metadata['type'])) {
                if ($metadata['type'] === 'reservation' && isset($metadata['reservation_id'])) {
                    $reservation = Reservation::find($metadata['reservation_id']);
                    if ($reservation) {
                        $reservation->payment_status = 'expired';
                        $reservation->save();
                    }
                } else if ($metadata['type'] === 'tickets' && isset($metadata['order_id'])) {
                    $order = Order::find($metadata['order_id']);
                    if ($order) {
                        $order->payment_status = 'expired';
                        $order->save();
                    }
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error handling expired payment: ' . $e->getMessage());
        }
    }

    private function handleFailedPayment($session)
    {
        try {
            DB::beginTransaction();

            $metadata = [];
            if (isset($session->metadata) && !empty($session->metadata)) {
                $metadata = json_decode(json_encode($session->metadata), true);
            }

            if (isset($metadata['type'])) {
                if ($metadata['type'] === 'reservation' && isset($metadata['reservation_id'])) {
                    $reservation = Reservation::find($metadata['reservation_id']);
                    if ($reservation) {
                        $reservation->payment_status = 'failed';
                        $reservation->save();
                    }
                } else if ($metadata['type'] === 'tickets' && isset($metadata['order_id'])) {
                    $order = Order::find($metadata['order_id']);
                    if ($order) {
                        $order->payment_status = 'failed';
                        $order->save();
                    }
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error handling failed payment: ' . $e->getMessage());
        }
    }
}
