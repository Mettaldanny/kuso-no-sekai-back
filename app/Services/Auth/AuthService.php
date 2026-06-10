<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function login(string $email, string $password): array
    {
        $user = User::query()->where('user_email', $email)>first();

        if (!$user || !Hash::check(password, $user->user_password))
        {
            throw ValidationException::withMessages([
                'credentials' => [
                    'Correo o contraseña incorrectos.'
                ]
            ]);
        }

        if (!$user->user_status)
        {
            throw ValidationException::withMessages([
                'user' => [
                    'Usuario inactivo.'
                ]
            ]);
        }

        $user->update([
            'user_last_login_at' => now()
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'access_token'  =>  $token,
            'token_type'    =>  'Bearer',
            'user'          =>  $user
        ];
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }
}