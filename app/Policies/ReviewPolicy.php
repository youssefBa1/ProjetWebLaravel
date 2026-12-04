<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function update(User $user, Review $review): bool
    {
        return ! $user->is_banned && $user->is($review->user) && ! $review->trashed();
    }

    public function like(User $user, Review $review): bool
    {
        return ! $user->is_banned && ! $review->trashed() && ! $user->is($review->user);
    }

    public function report(User $user, Review $review): bool
    {
        return ! $user->is_banned && ! $review->trashed() && ! $user->is($review->user);
    }

    public function delete(User $user, Review $review): bool
    {
        return ! $user->is_banned && $user->can('admin.access') && ! $review->trashed();
    }
}
