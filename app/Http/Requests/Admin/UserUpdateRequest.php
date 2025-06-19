<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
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
            'edit_firstname' => ['required', 'string', 'max:255', 'not_regex:/[0-9]/'],
            'edit_lastname' => ['required', 'string', 'max:255', 'not_regex:/[0-9]/'],
            'edit_email' => ['required', 'email', 'max:255', 'unique:users,email,' . $this->user->id],
            'edit_phone' => ['nullable', 'regex:/^(\+48|48)?[0-9]{9}$/'],
            'edit_password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'edit_role' => ['required', 'string', 'in:admin,user'],
        ];
    }
}
