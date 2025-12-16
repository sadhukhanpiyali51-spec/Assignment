<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define permission groups
        $permissions = [
            // Posts
            'posts.create',
            'posts.read',
            'posts.update',
            'posts.delete',
            // Comments
            'comments.create',
            'comments.read',
            'comments.update',
            'comments.delete',
            // Users
            'users.manage',
        ];

        // Create permissions
        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Create roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $user = Role::firstOrCreate(['name' => 'user']);

        // Assign permissions to roles
        $admin->syncPermissions(Permission::all());

        $user->syncPermissions([
            'posts.create',
            'posts.read',
            'comments.create',
            'comments.read',
        ]);
    }
}
