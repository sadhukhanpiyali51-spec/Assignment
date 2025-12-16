<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PostPolicy
{
    /**
     * Anyone (including guest) can view listing.
     */
    public function viewAny(?User $user)
    {
        return true;
    }

    /**
     * Anyone can view a specific post.
     */
    public function view(?User $user, Post $post)
    {
        return true;
    }

    /**
     * Any authenticated user may create a post.
     */
    public function create(User $user)
    {
        return $user !== null; // or $user->hasRole('user') || $user->hasRole('admin')
    }

    /**
     * Update: admin OR the owner (post->user_id).
     */
    public function update(User $user, Post $post)
    {
        return $user->hasRole('admin') || $user->id === $post->user_id;
    }

     /**
     * Delete: admin OR the owner (soft delete).
     */
    public function delete(User $user, Post $post)
    {
        return $user->hasRole('admin') || $user->id === $post->user_id;
    }

    public function restore(User $user, Post $post)
    {
        return $user->hasRole('admin');
    }

    public function forceDelete(User $user, Post $post)
    {
        return $user->hasRole('admin');
    }
}
