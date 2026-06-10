<?php

namespace App\Services\Auth;

use App\Models\User;
use App\Models\CompanyUser;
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
                'credentials'   =>  ['Correo o contraseña incorrectos.']
            ]);
        }

        if (!$user->user_status)
        {
            throw ValidationException::withMessages([
                'user'  =>  ['Usuario inactivo.']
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

    public function switchCompany(User $user, int $companyId): User
    {
        /**
         * SuperAdmin puede cambiar libremente.
         */
        if ($user->hasRole('SuperAdmin'))
        {
            $user->update(['active_company_id' => $companyId]);

            return $user->fresh();
        }

        $belongs = CompanyUser::query()
            ->where('user_id', $user->user_id)
            ->where('company_id', $companyId)
            ->where('company_user_status', 1)
            ->exists();

        if (!$belongs)
        {
            abort(403, 'No pertenece a la compañía seleccionada.');
        }

        $user->update(['active_company_id' => $companyId]);

        return $user->fresh();
    }
}