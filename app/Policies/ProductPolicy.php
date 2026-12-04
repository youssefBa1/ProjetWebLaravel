<?php

namespace App\Policies;

use App\Models\User;

class ProductPolicy
{
    public function manage(User $user): bool
    {
        return ! $user->is_banned && $user->can('manage-products');
    }
}
