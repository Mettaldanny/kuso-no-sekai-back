<?php

namespace App\Models\Traits;

use App\Models\Security\Role;
use App\Models\Security\UserRole;
use App\Models\Security\Permission;
use Illuminate\Database\Eloquent\Collection;

trait HasRoles
{
    /**
     * Roles del usuario.
     */
    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'user_roles',
            'user_id',
            'role_id'
        )->wherePivot(
            'company_id',
            $this->active_company_id
        );
    }

    /**
     * Obtener todos los permisos del usuario.
     */
    public function permissions(): Collection
    {
        return Permission::query()
            ->select('permissions.*')
            ->join(
                'role_permissions',
                'role_permissions.permission_id',
                '=',
                'permissions.permission_id'
            )
            ->join(
                'user_roles',
                'user_roles.role_id',
                '=',
                'role_permissions.role_id'
            )
            ->where(
                'user_roles.user_id',
                $this->user_id
            )
            ->where(
                'user_roles.company_id',
                $this->active_company_id
            )
            ->distinct()
            ->get();
    }

    /**
     * Verificar si tiene un rol.
     */
    public function hasRole(string $roleName): bool
    {
        return $this->roles()
                    ->where( 'role_name', $roleName)
                    ->exists();
    }

    /**
     * Verificar si tiene alguno de los roles.
     */
    public function hasAnyRole(array $roles): bool
    {
        /**
         * Caso especial SuperAdmin.
         */
        if ($roleName === 'SuperAdmin')
        {
            return UserRole::query()
                ->join(
                    'roles',
                    'roles.role_id',
                    '=',
                    'user_roles.role_id'
                )
                ->where(
                    'user_roles.user_id',
                    $this->user_id
                )
                ->whereNull(
                    'user_roles.company_id'
                )
                ->where(
                    'roles.role_name',
                    'SuperAdmin'
                )
                ->exists();
        }

        return $this->roles()
                    ->whereIn( 'role_name', $roles)
                    ->exists();
    }

    /**
     * Verificar permiso.
     */
    public function hasPermission(string $permissionSlug): bool
    {
        /**
         * SuperAdmin.
         */
        if ($this->hasRole('SuperAdmin'))
        {
            return true;
        }

        if (!$this->active_company_id)
        {
            return false;
        }

        return Permission::query()
            ->join('role_permissions', 'role_permissions.permission_id', '=', 'permissions.permission_id')
            ->join('user_roles', 'user_roles.role_id', '=', 'role_permissions.role_id')
            ->where('user_roles.user_id', $this->user_id)
            ->where('user_roles.company_id', $this->active_company_id)
            ->where('permissions.permission_slug', $permissionSlug)
            ->exists();
    }

    /**
     * Asignar rol.
     */
    public function assignRole(int $roleId, ? int $companyId): void
    {
        $exists = UserRole::query()
                            ->where('user_id', $this->user_id)
                            ->where('company_id', $companyId)
                            ->where('role_id', $roleId)
                            ->exists();

        if (!$exists)
        {
            UserRole::create([
                'user_id'       =>  $this->user_id,
                'company_id'    =>  $companyId,
                'role_id'       =>  $roleId
            ]);
        }
    }

    /**
     * Quitar rol.
     */
    public function removeRole(int $roleId, ? int $companyId): void
    {
        UserRole::query()
                    ->where('user_id', $this->user_id)
                    ->where('company_id', $companyId)
                    ->where('role_id', $roleId)
                    ->delete();
    }

    /**
     * Reemplazar roles.
     */
    public function syncRoles(array $roleIds, ? int $companyId): void
    {
        UserRole::query()
                    ->where('user_id', $this->user_id)
                    ->where('company_id', $companyId)
                    ->delete();

        foreach ($roleIds as $roleId)
        {
            UserRole::create([
                'user_id'       => $this->user_id,
                'company_id'    => $companyId,
                'role_id'       => $roleId
            ]);
        }
    }

    public function roleNames(): array
    {
        return $this->roles()
                    ->pluck('role_name')
                    ->toArray();
    }

    public function permissionNames(): array
    {
        return $this->permissions()
                    ->pluck('permission_slug')
                    ->toArray();
    }
}