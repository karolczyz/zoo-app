<?php

namespace App\Http\Requests\Ticket;

use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'tickets' => ['required', 'array'],
            'tickets.*.type_id' => ['required', 'exists:ticket_types,id'],
            'tickets.*.quantity' => ['required', 'integer', 'min:0'],
        ];
    }

    public function validateTicketCount(Reservation $reservation): bool
    {
        $totalQuantity = 0;
        $tickets = $this->validated('tickets');

        foreach ($tickets as $ticket) {
            if (isset($ticket['quantity']) && is_numeric($ticket['quantity'])) {
                $totalQuantity += (int)$ticket['quantity'];
            }
        }

        return $totalQuantity === $reservation->group_size;
    }
}
