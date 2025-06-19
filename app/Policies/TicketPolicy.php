<?php

namespace App\Policies;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TicketPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view the ticket.
     */
    public function view(User $user, Ticket $ticket): bool
    {
        return $user->id === $ticket->user_id;
    }

    /**
     * Determine whether the user can download the ticket.
     */
    public function download(User $user, Ticket $ticket): bool
    {
        return $user->id === $ticket->user_id && $ticket->payment_status === 'paid';
    }

    /**
     * Determine whether the user can pay for the ticket.
     */
    public function pay(User $user, Ticket $ticket): bool
    {
        return $user->id === $ticket->user_id && $ticket->payment_status !== 'paid';
    }
}
