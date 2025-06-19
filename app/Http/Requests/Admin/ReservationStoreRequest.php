<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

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
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'group_size' => ['required', 'integer', 'min:5', 'max:20'],
            'status' => ['required', 'in:pending,confirmed,cancelled,completed'],
            'guide_requested' => ['sometimes', 'boolean'],
            'guide_id' => ['nullable', 'exists:guides,id'],
        ];
    }
}
