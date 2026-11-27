<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Permissions
        $permissions = [
            'manage companies',

            'view users',
            'create users',
            'edit users',
            'delete users',

            'view employees',
            'create employees',
            'edit employees',
            'delete employees',

            'manage departments',
            'manage designations',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Roles
        $superAdmin = Role::firstOrCreate([
            'name' => 'Super Admin',
            'guard_name' => 'web',
        ]);

        $companyAdmin = Role::firstOrCreate([
            'name' => 'Company Admin',
            'guard_name' => 'web',
        ]);

        // Super Admin gets all permissions
        $superAdmin->syncPermissions(Permission::all());

        // Company Admin permissions
        $companyAdmin->syncPermissions([
            'view employees',
            'create employees',
            'edit employees',
            'delete employees',
            'manage departments',
            'manage designations',
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}