<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TicketStoreRequest;
use App\Http\Requests\Admin\TicketUpdateRequest;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with(['ticketType', 'user']);

        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('firstname', 'LIKE', "%{$search}%")
                  ->orWhere('lastname', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $tickets = $query->latest()->paginate(10)->withQueryString();

        $ticketCounts = [
            'total' => Ticket::count(),
            'active' => Ticket::where('valid_until', '>=', now())
                        ->where('used', false)
                        ->count(),
            'used' => Ticket::where('used', true)->count(),
            'expired' => Ticket::where('valid_until', '<', now())->count(),
            'guest' => Ticket::whereNull('user_id')->count(),
            'registered' => Ticket::whereNotNull('user_id')->count(),
        ];

        $ticketTypes = TicketType::all();
        $users = User::all();

        return view('panels.admin.tickets.index', compact('tickets', 'ticketCounts', 'ticketTypes', 'users'));
    }

    public function store(TicketStoreRequest $request)
    {
        $data = $request->validated();

        if (!isset($data['valid_until']) && isset($data['ticket_type_id'])) {
            $ticketType = TicketType::findOrFail($data['ticket_type_id']);
            $validFrom = $data['valid_from'] ?? now()->format('Y-m-d');
            $data['valid_until'] = date('Y-m-d', strtotime($validFrom . ' + 30 days'));
        }

        return DB::transaction(function () use ($data, $request) {
            if (!isset($data['user_id']) && $request->user() && $request->user()->role !== 'admin') {
                $data['user_id'] = $request->user()->id;
            }

            $ticket = Ticket::create($data);

            $ticket->generateQrCode();

            return redirect()->route('admin.tickets.index')
                ->with('success', 'Bilet został dodany pomyślnie.');
        });
    }

    public function update(TicketUpdateRequest $request, Ticket $ticket)
    {
        $data = $request->validated();

        $ticketData = [
            'firstname' => $data['edit_firstname'],
            'lastname' => $data['edit_lastname'],
            'email' => $data['edit_email'],
            'valid_from' => $data['edit_valid_from'],
            'valid_until' => $data['edit_valid_until'],
            'ticket_type_id' => $data['edit_ticket_type_id'],
            'quantity' => $data['edit_quantity'],
            'price' => $data['edit_price'],
        ];

        if (isset($data['edit_user_id']) && !empty($data['edit_user_id'])) {
            $ticketData['user_id'] = $data['edit_user_id'];
        } else {
            $ticketData['user_id'] = null;
        }

        if (isset($data['edit_reservation_id'])) {
            $ticketData['reservation_id'] = $data['edit_reservation_id'];
        }

        $ticketData['used'] = $request->has('edit_used');

        $ticket->update($ticketData);

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Bilet został zaktualizowany pomyślnie.');
    }

    public function destroy(Ticket $ticket)
    {
        if ($ticket->used) {
            return redirect()->route('admin.tickets.index')
                ->with('error', 'Nie można usunąć wykorzystanego biletu.');
        }

        $ticket->delete();

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Bilet został pomyślnie usunięty.');
    }

    public function markAsUsed(Ticket $ticket)
    {
        if ($ticket->valid_until < now()) {
            return redirect()->route('admin.tickets.index')
                ->with('error', 'Nie można wykorzystać przeterminowanego biletu.');
        }

        if ($ticket->used) {
            return redirect()->route('admin.tickets.index')
                ->with('error', 'Ten bilet został już wykorzystany.');
        }

        $ticket->update(['used' => true]);

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Bilet został oznaczony jako wykorzystany.');
    }
}
