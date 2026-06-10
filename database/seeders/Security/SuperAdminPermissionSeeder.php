<?php

namespace Database\Seeders\Security;

use App\Models\Security\Role;
use Illuminate\Database\Seeder;
use App\Models\Security\Permission;
use App\Models\Security\RolePermission;

class SuperAdminPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::where('role_name', 'SuperAdmin')->first();

        Permission::all()->each(function ($permission) use ($role)
        {
            RolePermission::firstOrCreate([
                'role_id'       => $role->role_id,
                'permission_id' => $permission->permission_id
            ]);

        });
    }
}
