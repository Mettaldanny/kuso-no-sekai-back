<?php

namespace App\Services\Security;

use App\Models\User;
use App\Models\Security\Permission;

class AuthorizationService
{
    /**
     * Verificar permiso.
     */
    public function can(User $user, string $permissionSlug): bool
    {

        if ($user->hasRole('SuperAdmin'))
        {
            return true;
        }

        return $user->hasPermission(
            $permissionSlug
        );

    }

    /**
     * Verificar varios permisos.
     */
    public function canAny(User $user, array $permissions): bool
    {
        /**
         * SuperAdmin siempre autorizado.
         */
        if ($user->hasRole('SuperAdmin'))
        {
            return true;
        }

        foreach ($permissions as $permission)
        {
            if ($user->hasPermission($permission))
            {
                return true;
            }
        }

        return false;
    }

    /**
     * Obtener todos los permisos.
     */
    public function permissions(User $user): array
    {
        /**
         * SuperAdmin.
         */
        if ($user->hasRole('SuperAdmin'))
        {
            return $user
                ->permissions()
                ->pluck('permission_slug')
                ->toArray();
        }

        return $user->permissionNames();       
    }
}