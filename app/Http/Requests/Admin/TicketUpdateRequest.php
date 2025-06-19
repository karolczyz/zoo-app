<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TicketUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'edit_user_id' => ['nullable', 'exists:users,id'],
            'edit_reservation_id' => ['nullable', 'exists:reservations,id'],
            'edit_firstname' => ['required', 'string', 'max:255', 'not_regex:/[0-9]/'],
            'edit_lastname' => ['required', 'string', 'max:255', 'not_regex:/[0-9]/'],
            'edit_email' => ['required', 'email', 'max:255'],
            'edit_valid_from' => ['required', 'date', 'after_or_equal:today'],
            'edit_valid_until' => ['required', 'date', 'after:edit_valid_from'],
            'edit_ticket_type_id' => ['required', 'exists:ticket_types,id'],
            'edit_quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'edit_price' => ['required', 'numeric', 'min:0', 'max:99999.99'],
            'edit_used' => ['sometimes', 'boolean'],
        ];
    }
}
