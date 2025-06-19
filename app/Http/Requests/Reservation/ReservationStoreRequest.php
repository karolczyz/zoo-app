<?php

namespace App\Http\Requests\Reservation;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;

class ReservationStoreRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
           'visit_date' => [
                'required',
                'date',
                'after_or_equal:today',
                function ($attribute, $value, $fail) {
                    $hasReservation = Reservation::where('user_id', Auth::id())
                        ->whereDate('visit_date', $value)
                        ->where('status', '!=', 'cancelled') // Dodaj ten warunek
                        ->exists();

                    if ($hasReservation) {
                        $fail('Masz już aktywną rezerwację na wybrany dzień.');
                    }
    },
            ],
            'group_size' => ['required','integer','min:1','max:20'],
            'guide_requested' => ['boolean'],
        ];
    }
}
