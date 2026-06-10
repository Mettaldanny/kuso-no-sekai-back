<?php

namespace App\Models\Traits;

use App\Models\Scopes\TenantScope;

trait BelongsToTenant
{
    protected static function bootBelongsToTenant()
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model) 
        {
            if (auth()->check())
            {
                $user = auth()->user();

                if ($user->company_id)
                {
                    $model->company_id = $user->company_id;
                    $model->country_id = $user->country_id;
                }
            }
        });
    }
}