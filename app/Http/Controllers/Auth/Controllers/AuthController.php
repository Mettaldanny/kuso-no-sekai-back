<?php

namespace App\Http\Controllers\Auth\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Company\SwitchCompanyRequest;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        $user = User::query()->where('user_email', $request->user_email)->first();

        if (!$user)
        {
            return response()->json([
                'message' => 'Usuario o contraseña incorrectos.'
            ], 401);
        }

        if (!$user->user_status)
        {
            return response()->json([
                'message' => 'Usuario inactivo.'
            ], 403);
        }

        if (!Hash::check($request->user_password, $user->user_password))
        {
            return response()->json([
                'message' => 'Usuario o contraseña incorrectos.'
            ], 401);
        }

        $user->update(['user_last_login_at' => now()]);

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'token'         => $token,

            'user'          => [
                'user_id'           =>  $user->user_id,
                'user_name'         =>  $user->user_name,
                'user_surname'      =>  $user->user_surname,
                'user_email'        =>  $user->user_email
            ],

            'roles'         => $user->roles()->get(),
            'permissions'   => $user->permissions()
        ]);
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Sesión cerrada correctamente.'
        ]);
    }

    /**
     * Usuario actual
     */
    public function me(Request $request)
    {
        $user = $request->user();

        return response()->json([

            'user' => [

                'user_id'       =>  $user->user_id,
                'user_name'     =>  $user->user_name,
                'user_surname'  =>  $user->user_surname,
                'user_email'    =>  $user->user_email,
                'user_status'   =>  $user->user_status

            ],

            'roles' => $user->roles()->get(),
            'permissions' => $user->permissions()

        ]);
    }

    /**
     * Revocar todos los tokens
     */
    public function logoutAll(Request $request)
    {
        $request->user()->tokens()->delete();

        return response()->json([
            'message' => 'Todas las sesiones fueron cerradas.'
        ]);
    }

    public function switchCompany(SwitchCompanyRequest $request): JsonResponse
    {
        $user = $this->authService->switchCompany(
            $request->user(),
            $request->company_id
        );

        return response()->json([
            'success'   =>  true,
            'message'   =>  'Compañía cambiada correctamente.',
            'user'      =>  new AuthUserResource($user)
        ]);
    }
}
