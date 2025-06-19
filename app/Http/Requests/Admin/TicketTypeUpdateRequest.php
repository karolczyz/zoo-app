<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TicketTypeUpdateRequest extends FormRequest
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
            'edit_name' => ['required', 'string', 'max:255', 'not_regex:/[0-9]/'],
            'edit_price' => ['required', 'numeric', 'min:0', 'max:9999.99'],
            'edit_description' => ['nullable', 'string'],
        ];
    }
}
