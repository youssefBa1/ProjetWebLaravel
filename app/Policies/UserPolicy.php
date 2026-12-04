<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function update(User $authenticatedUser, User $user): bool
    {
        return $authenticatedUser->is($user) && ! $authenticatedUser->is_banned;
    }

    public function ban(User $authenticatedUser, User $user): bool
    {
        return ! $authenticatedUser->is_banned
            && $authenticatedUser->can('admin.access')
            && ! $authenticatedUser->is($user)
            && ! $user->hasRole('admin');
    }

    public function unban(User $authenticatedUser, User $user): bool
    {
        return ! $authenticatedUser->is_banned
            && $authenticatedUser->can('admin.access')
            && ! $authenticatedUser->is($user);
    }
}
