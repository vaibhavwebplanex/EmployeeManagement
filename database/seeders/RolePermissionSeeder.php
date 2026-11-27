<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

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

        $superAdmin = Role::firstOrCreate([
            'name' => 'Super Admin',
            'guard_name' => 'web',
        ]);

        $companyAdmin = Role::firstOrCreate([
            'name' => 'Company Admin',
            'guard_name' => 'web',
        ]);

        $superAdmin->syncPermissions(Permission::all());

        $companyAdmin->syncPermissions([
            'view employees',
            'create employees',
            'edit employees',
            'delete employees',
            'manage departments',
            'manage designations',
        ]);

        $user = User::where('email', 'vaibhav@gmail.com')->first();

        if ($user && !$user->hasRole('Super Admin')) {
            $user->assignRole($superAdmin);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
