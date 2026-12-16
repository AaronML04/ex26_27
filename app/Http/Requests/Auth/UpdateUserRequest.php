<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        // El usuario de la URL puede ser distinto del administrador que envía la petición.
        $user = $this->route('user');

        // sometimes permite cambiar solo los campos enviados.
        // ignore permite conservar el correo o DNI del usuario que estamos editando.
        return [
            'name' => 'sometimes|required|string|max:100',
            'lastname' => 'sometimes|required|string|max:100',
            'dni' => ['sometimes', 'required', 'string', 'max:20', Rule::unique('users')->ignore($user)],
            'email' => ['sometimes', 'required', 'email', 'max:100', Rule::unique('users')->ignore($user)],
            'phone' => 'nullable|string|max:20',
            'password' => 'sometimes|required|string|min:8|confirmed',
            'role_id' => 'sometimes|required|integer|exists:roles,id',
        ];
    }
}
