<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Security\Module;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [

            [
                'module_name' => 'Usuarios',
                'module_slug' => 'users',
                'module_icon' => 'users',
                'module_order' => 1,
            ],

            [
                'module_name' => 'Roles',
                'module_slug' => 'roles',
                'module_icon' => 'shield',
                'module_order' => 2,
            ],

            [
                'module_name' => 'Permisos',
                'module_slug' => 'permissions',
                'module_icon' => 'key',
                'module_order' => 3,
            ],

            [
                'module_name' => 'Empresas',
                'module_slug' => 'companies',
                'module_icon' => 'building',
                'module_order' => 4,
            ],

            [
                'module_name' => 'Sucursales',
                'module_slug' => 'branches',
                'module_icon' => 'map-pin',
                'module_order' => 5,
            ]

        ];

        foreach ($modules as $module)
        {
            Module::updateOrCreate(
                [
                    'module_slug' => $module['module_slug']
                ],
                $module
            );
        }
    }
}
