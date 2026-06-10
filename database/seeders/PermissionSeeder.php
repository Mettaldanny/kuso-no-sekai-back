<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Security\Module;
use App\Models\Security\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $actions = [
            'view',
            'create',
            'update',
            'delete'
        ];

        $modules = Module::all();

        foreach ($modules as $module)
        {
            foreach ($actions as $action)
            {
                Permission::updateOrCreate(
                    [
                        'permission_slug' =>
                            $module->module_slug . '.' . $action
                    ],
                    [
                        'module_id' =>
                            $module->module_id,

                        'permission_name' =>
                            ucfirst($action),

                        'permission_status' => 1
                    ]
                );
            }
        }
    }
}
