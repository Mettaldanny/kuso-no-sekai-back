<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Support\TenantContext;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check())
        {
            return $next($request);
        }

        $user = auth()->user();

        $tenant = new TenantContext();

        // SUPERADMIN
        if ($user->company_id === null)
        {

            $tenant->companyId = session('active_company_id');

            $tenant->countryId = session('active_country_id');

        } else {

            $tenant->companyId = $user->company_id;

            $tenant->countryId = $user->country_id;
        }

        app()->instance(TenantContext::class, $tenant);

        return $next($request);
    }
}
