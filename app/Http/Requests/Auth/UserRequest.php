<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    // El registro es público, por eso no exigimos un usuario autenticado.
    public function authorize(): bool
    {
        return true;
    }

    // confirmed compara password con password_confirmation.
    public function rules(): array
    {
        return [
            'firstname' => 'required|string|max:100',
            'lastname' => 'required|string|max:100',
            'dni' => 'required|unique:users|string|max:20',
            'email' => 'required|unique:users|email|max:100',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ];
    }

    // Las claves combinan el campo y la regla que ha fallado.
    public function messages()
    {
        return [
            'firstname.required' => "Has d'informar un nom",
            'lastname.required' => "Has d'informar un llinatge",
            'dni.required' => "Has d'informar un DNI",
            'email.required' => "Has d'informar un email",
            'dni.unique' => "El DNI ja està registrat",
            'email.unique' => "L'email ja està registrat",
            'password.required' => "Has d'informar una contrasenya",
            'password.min' => "La contrasenya ha de tenir com a mínim 8 caràcters",
            'password.confirmed' => "Les contrasenyes no coincideixen",
        ];
    }
}
