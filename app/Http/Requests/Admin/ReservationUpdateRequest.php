<?php

namespace App\Http\Requests\Admin;

use App\Models\JoinedGroupReservation;
use Illuminate\Foundation\Http\FormRequest;

class ReservationUpdateRequest extends FormRequest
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
            'user_id' => 'required|exists:users,id',
            'visit_date' => 'required|date|after_or_equal:today',
            'group_size' => [
                    'required',
                    'integer',
                    'min:5',
                    'max:20',
                    function ($attribute, $value, $fail) {
                        $reservation = $this->route('reservation');

                        if ($reservation->joined_group_reservation_id && (int)$value > (int)$reservation->group_size) {
                            $additionalSize = (int)$value - (int)$reservation->group_size;
                            $currentGroup = JoinedGroupReservation::find($reservation->joined_group_reservation_id);

                            if ($currentGroup && (int)$currentGroup->capacity < (int)$additionalSize) {
                                $fail("Brak wystarczającej liczby miejsc w grupie. Dostępne miejsca: {$currentGroup->capacity}.");
                            }
                        }

                        if ($this->has('guide_requested') && !empty($this->guide_id) &&
                            (!$reservation->guide_requested ||
                            ($reservation->joinedGroupReservation && $reservation->joinedGroupReservation->guide_id != $this->guide_id))) {

                            $existingGroup = JoinedGroupReservation::where('visit_date', $this->visit_date)
                                ->where('guide_id', $this->guide_id)
                                ->orderBy('capacity', 'desc')
                                ->first();

                            if ($existingGroup && (int)$existingGroup->capacity < (int)$value) {
                                $fail("Brak wystarczającej liczby miejsc w grupie z wybranym przewodnikiem. Dostępne miejsca: {$existingGroup->capacity}.");
                            }
                        }
                    },
                ],
            'status' => 'required|in:pending,confirmed,cancelled,completed',
            'guide_id' => 'required_with:guide_requested|exists:guides,id',
        ];
    }
}
