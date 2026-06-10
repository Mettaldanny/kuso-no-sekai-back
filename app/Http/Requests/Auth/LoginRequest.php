<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_email'        => ['required', 'email'],
            'user_password'     => ['required']
        ];
    }

    public function messages(): array
    {
        return [
            'user_email.required'       => 'El correo electrónico es requerido.',
            'user_email.email'          => 'El correo electrónico no es válido.',
            'user_password.required'    => 'La contraseña es requerida.'
        ];
    }
}
