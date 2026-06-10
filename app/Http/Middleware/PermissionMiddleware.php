<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Services\Security\AuthorizationService;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user)
        {
            abort(Response::HTTP_UNAUTHORIZED, 'No autenticado.');
        }

        if (!$this->authorizationService->can($user, $permission))
        {
            abort(Response::HTTP_FORBIDDEN, 'No autorizado.');
        }

        return $next($request);
    }
}
