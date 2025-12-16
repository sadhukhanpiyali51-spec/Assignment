<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;

class DynamicUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = Role::whereIn('name', ['admin','user'])->get();
        if ($roles->isEmpty()) {
            $this->command->info('No roles found. Run PermissionRoleSeeder first.');
            return;
        }


        // Create 10 users and randomly assign roles
        User::factory()->count(10)->create()->each(function ($user) use ($roles) {
            $user->assignRole($roles->random()->name);
        });
    }
}
