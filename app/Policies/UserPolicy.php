<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $authUser): bool
    {
        return $authUser->hasRole('admin');
    }

    public function view(User $authUser, User $user): bool
    {
        return $authUser->hasRole('admin') || $authUser->id === $user->id;
    }

    public function create(User $authUser): bool
    {
        return $authUser->hasRole('admin');
    }

    public function update(User $authUser, User $user): bool
    {
        // Admins can update anyone, users can update themselves
        if ($authUser->hasRole('admin')) {
            return true;
        }
        return $authUser->id === $user->id;
    }

    public function delete(User $authUser, User $user): bool
    {
        // Prevent deleting admin accounts
        if ($user->hasRole('admin')) {
            return false;
        }
        return $authUser->hasRole('admin');
    }

    public function restore(User $authUser, User $user): bool
    {
        return $authUser->hasRole('admin');
    }

    public function forceDelete(User $authUser, User $user): bool
    {
        return $authUser->hasRole('admin');
    }
}