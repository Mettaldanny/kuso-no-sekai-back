<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Database\Seeders\ModuleSeeder;
use Database\Seeders\PermissionSeeder;

use Database\Seeders\Security\SuperAdminRoleSeeder;
use Database\Seeders\Security\SuperAdminUserSeeder;
use Database\Seeders\Security\SuperAdminPermissionSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ModuleSeeder::class,
            PermissionSeeder::class,

            SuperAdminRoleSeeder::class,
            SuperAdminUserSeeder::class,
            SuperAdminPermissionSeeder::class,
        ]);
    }
}
