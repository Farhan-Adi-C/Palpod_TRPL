<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\AudioPodcast;
use App\Models\User;

class AudioPodcastPolicy
{
    /**
     * Determine whether the user can view any audio podcasts in admin.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::ContentManager);
    }

    /**
     * Determine whether the user can view a specific audio podcast in admin.
     */
    public function view(User $user, AudioPodcast $audioPodcast): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::ContentManager);
    }

    /**
     * Determine whether the user can create audio podcasts.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::ContentManager);
    }

    /**
     * Determine whether the user can update an audio podcast.
     */
    public function update(User $user, AudioPodcast $audioPodcast): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::ContentManager);
    }

    /**
     * Determine whether the user can delete an audio podcast.
     */
    public function delete(User $user, AudioPodcast $audioPodcast): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::ContentManager);
    }
}
