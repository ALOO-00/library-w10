<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function updateRole(User $currentUser, User $targetUser): bool
    {
        return $currentUser->isAdmin() && $currentUser->id !== $targetUser->id;
    }
}
