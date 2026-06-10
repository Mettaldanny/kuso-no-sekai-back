<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CompanyContextMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (!$user)
        {
            abort( Response::HTTP_UNAUTHORIZED);
        }

        if ($user->hasRole('SuperAdmin'))
        {
            return $next($request);
        }

        if (!$user->active_company_id)
        {
            abort( 428, 'Debe seleccionar una compañía.');
        }

        $belongs = $user->companies()->where('companies.company_id',$user->active_company_id)->exists();

        if (!$belongs)
        {
            abort(Response::HTTP_FORBIDDEN, 'No pertenece a la compañía seleccionada.');
        }

        app()->instance('active_company_id', $user->active_company_id);

        return $next($request);
    }
}
