<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    /**
     * Determine whether the user can view the comment moderation queue.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::ContentManager);
    }

    /**
     * Determine whether the user can approve or reject comments.
     */
    public function moderate(User $user, Comment $comment): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::ContentManager);
    }

    /**
     * Determine whether the user can delete a comment.
     */
    public function delete(User $user, Comment $comment): bool
    {
        return $user->hasRole(UserRole::SuperAdmin, UserRole::ContentManager);
    }
}
