<?php

namespace App\Http\Controllers;

use App\Models\TicketType;
use App\Models\Ticket;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\TicketService;
use Stripe\StripeClient;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderConfirmationMail;

class TicketController extends Controller
{
    public function __construct(
        protected readonly TicketService $ticketService,
        protected readonly StripeClient $stripe
    ) {
        $this->middleware('auth')->only(['myTickets']);
    }

    public function showTicketTypes(): View
    {
        $ticketTypes = TicketType::all();
        return view('tickets.types', compact('ticketTypes'));
    }

    public function storeTicketSelection(Request $request)
    {
        $validated = $request->validate([
            'tickets' => 'required|array',
            'tickets.*.type_id' => 'required|exists:ticket_types,id',
            'tickets.*.quantity' => 'required|integer|min:0',
        ]);

        $selectedTickets = [];
        $totalAmount = 0;
        $totalQuantity = 0;

        foreach ($validated['tickets'] as $data) {
            if ($data['quantity'] > 0) {
                $ticketType = TicketType::findOrFail($data['type_id']);
                $quantity = (int)$data['quantity'];
                $subtotal = (float)$ticketType->price * $quantity;
                $selectedTickets[] = [
                    'type_id' => $ticketType->id,
                    'name' => $ticketType->name,
                    'price' => $ticketType->price,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal
                ];
                $totalAmount += $subtotal;
                $totalQuantity += $quantity;
            }
        }

        if ($totalQuantity === 0) {
            return back()->with('error', 'Wybierz przynajmniej jeden bilet.');
        }

        $request->session()->put([
            'selected_tickets' => $selectedTickets,
            'total_amount' => $totalAmount
        ]);

        return redirect()->route('tickets.checkout');
    }

    public function showCheckout(Request $request)
    {
        $selectedTickets = $request->session()->get('selected_tickets');
        $totalAmount = $request->session()->get('total_amount');

        if (empty($selectedTickets) || !is_array($selectedTickets)) {
            return redirect()->route('tickets.types')->with('error', 'Najpierw wybierz bilety.');
        }

        return view('tickets.checkout', compact('selectedTickets', 'totalAmount'));
    }

    public function processOrder(Request $request)
    {
        $selectedTickets = $request->session()->get('selected_tickets');
        $totalAmount = $request->session()->get('total_amount');

        if (empty($selectedTickets) || !is_array($selectedTickets)) {
            return redirect()->route('tickets.types')->with('error', 'Najpierw wybierz bilety.');
        }

        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'visit_date' => 'required|date|after_or_equal:today',
        ]);

        DB::beginTransaction();
        try {
            $order = new Order();
            $order->order_number = 'ZOO-' . date('Ymd') . '-' . strtoupper(Str::random(5));
            $order->user_id = Auth::id();
            $order->firstname = $validated['firstname'];
            $order->lastname = $validated['lastname'];
            $order->email = $validated['email'];
            $order->phone = $validated['phone'];
            $order->visit_date = $validated['visit_date'];
            $order->total_amount = $totalAmount;
            $order->status = 'pending';
            $order->payment_status = 'pending';
            $order->save();

            $visitDate = new \DateTime($validated['visit_date']);

            foreach ($selectedTickets as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'ticket_type_id' => $item['type_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
                $this->ticketService->createTicketsForOrder(
                    $item['type_id'],
                    $item['quantity'],
                    $validated['firstname'],
                    $validated['lastname'],
                    $validated['email'],
                    $order->id,
                    $visitDate
                );
            }
            DB::commit();
            $request->session()->forget(['selected_tickets', 'total_amount']);
            return redirect()->route('checkout.tickets', ['order' => $order->id]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Błąd podczas składania zamówienia: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->with('error', 'Wystąpił błąd podczas składania zamówienia. Spróbuj ponownie.');
        }
    }

    public function showOrderConfirmation(Request $request, Order $order)
    {
        $order->load(['tickets.ticketType', 'items.ticketType']);

        if (Auth::check()) {
            if ($order->user_id !== Auth::id()) {
                abort(403, 'To zamówienie nie należy do Ciebie.');
            }
        } else {
            $hasValidToken = $request->query('token') && $order->access_token &&
                            hash_equals($order->access_token, $request->query('token'));

            $hasValidSession = $request->session()->has('payment_gateway_success') ||
                            $request->query('session_id');

            if (!$hasValidToken && !$hasValidSession) {
                abort(403, 'Brak dostępu do tego zamówienia.');
            }
        }

        $order->refresh();

        $justReturnedFromPayment = $request->session()->has('payment_gateway_success');
        if($justReturnedFromPayment) {
            $request->session()->flash('payment_gateway_success_displayed', true);
        }

        if($justReturnedFromPayment) {
            Mail::to($order->email)->send(new OrderConfirmationMail($order));
        }

        return view('tickets.order-confirmation', compact('order', 'justReturnedFromPayment'));
    }

    public function showSingleTicket(Ticket $ticket)
    {
        $ticket->load(['ticketType', 'order']);

        if ($ticket->user_id && Auth::check() && $ticket->user_id !== Auth::id()) {
            abort(403, 'Nie masz uprawnień do przeglądania tego biletu.');
        }
        if (!$ticket->order || $ticket->order->payment_status !== 'paid' || $ticket->order->status !== 'completed') {
            abort(403, 'Ten bilet nie jest jeszcze aktywny lub zamówienie nie zostało opłacone.');
        }

        return view('tickets.single-ticket', compact('ticket'));
    }

    public function myTickets()
    {
        $userId = Auth::id();
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Musisz być zalogowany, aby zobaczyć swoje bilety.');
        }

        $tickets = Ticket::where('user_id', $userId)
            ->whereHas('order', function ($query) {
                $query->where('payment_status', 'paid')->where('status', 'completed');
            })
            ->with(['ticketType', 'order'])
            ->orderByDesc('created_at')
            ->get();

        return view('tickets.my-tickets', compact('tickets'));
    }
}
