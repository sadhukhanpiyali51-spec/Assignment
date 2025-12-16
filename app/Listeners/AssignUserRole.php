<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Registered;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Spatie\Permission\Models\Role;

class AssignUserRole
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }
    
    /**
     * Handle the event.
     */
    public function handle(Registered $event): void
    {
        $user = $event->user;

        if (! $user) {
            return;
        }

        // Ensure the role exists, create if missing
        $role = Role::firstOrCreate(['name' => 'user']);

        // Assign the role if user doesn't already have it
        if (method_exists($user, 'assignRole') && ! $user->hasRole($role->name)) {
            $user->assignRole($role->name);
        }
    }
}
