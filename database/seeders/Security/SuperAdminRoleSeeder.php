<?php

namespace Database\Seeders\Security;

use Illuminate\Database\Seeder;
use App\Models\Security\Role;

class SuperAdminRoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::updateOrCreate(
            [
                'role_name'     => 'SuperAdmin',
                'company_id'    => null
            ],
            [
                'role_description'  => 'Administrador global del sistema',
                'is_system'         => true,
                'role_status'       => true
            ]
        );
    }
}
