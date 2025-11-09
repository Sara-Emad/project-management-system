<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'projects.create',
            'projects.update',
            'projects.delete',
            'projects.view',
            'tasks.create',
            'tasks.update',
            'tasks.delete',
            'tasks.view',
            'comments.create',
            'comments.view',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        $manager = Role::create(['name' => 'manager']);
        $manager->givePermissionTo([
            'projects.view',
            'tasks.create',
            'tasks.update',
            'tasks.delete',
            'tasks.view',
            'comments.create',
            'comments.view',
        ]);

        $user = Role::create(['name' => 'user']);
        $user->givePermissionTo([
            'projects.view',
            'tasks.view',
            'comments.create',
            'comments.view',
        ]);
    }
}

