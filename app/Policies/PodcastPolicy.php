<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Podcast;
use App\Models\User;

class PodcastPolicy
{
    /**
     * Determine whether the user can view any video podcasts in admin.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::ContentManager);
    }

    /**
     * Determine whether the user can view a specific video podcast in admin.
     */
    public function view(User $user, Podcast $podcast): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::ContentManager);
    }

    /**
     * Determine whether the user can create video podcasts.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::ContentManager);
    }

    /**
     * Determine whether the user can update a video podcast.
     */
    public function update(User $user, Podcast $podcast): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::ContentManager);
    }

    /**
     * Determine whether the user can delete a video podcast.
     */
    public function delete(User $user, Podcast $podcast): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::ContentManager);
    }
}
