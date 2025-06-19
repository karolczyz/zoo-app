<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class TicketService
{
    public function createTicketsForReservation(Reservation $reservation, array $ticketData)
    {
        Log::info('Rozpoczęcie tworzenia biletów dla rezerwacji', [
            'reservation_id' => $reservation->id,
            'ticket_data' => $ticketData
        ]);

        $createdTicketsCount = 0;

        foreach ($ticketData as $data) {
            if ($data['quantity'] > 0) {
                $ticketType = TicketType::findOrFail($data['type_id']);
                $quantity = $data['quantity'];

                for ($i = 0; $i < $quantity; $i++) {
                    $ticket = new Ticket();
                    $ticket->user_id = Auth::id();
                    $ticket->reservation_id = $reservation->id;
                    $ticket->firstname = Auth::user()->firstname;
                    $ticket->lastname = Auth::user()->lastname;
                    $ticket->email = Auth::user()->email;
                    $ticket->valid_from = $reservation->visit_date;
                    $ticket->valid_until = clone $reservation->visit_date;
                    $ticket->valid_until->modify('+1 day');
                    $ticket->ticket_type_id = $data['type_id'];
                    $ticket->quantity = 1;
                    $ticket->price = $ticketType->price;
                    $ticket->used = false;
                    $ticket->save();

                    $ticket->generateQrCode();
                    $createdTicketsCount++;
                }
            }
        }

        Log::info('Zakończono tworzenie biletów dla rezerwacji', [
            'reservation_id' => $reservation->id,
            'created_tickets' => $createdTicketsCount
        ]);

        return $createdTicketsCount;
    }

    public function createTicketsForOrder(
        int $ticketTypeId,
        int $quantity,
        string $firstname,
        string $lastname,
        string $email,
        int $orderId,
        \DateTime $visitDate
    ) {
        $ticketType = TicketType::findOrFail($ticketTypeId);

        for ($i = 0; $i < $quantity; $i++) {
            $ticket = new Ticket();
            $ticket->user_id = Auth::check() ? Auth::id() : null;
            $ticket->order_id = $orderId;
            $ticket->firstname = $firstname;
            $ticket->lastname = $lastname;
            $ticket->email = $email;
            $ticket->valid_from = $visitDate;
            $ticket->valid_until = (clone $visitDate)->modify('+1 day');
            $ticket->ticket_type_id = $ticketTypeId;
            $ticket->quantity = 1;
            $ticket->price = $ticketType->price;
            $ticket->used = false;
            $ticket->save();

            $ticket->generateQrCode();
        }
    }
}
