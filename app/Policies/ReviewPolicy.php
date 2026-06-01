<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function create(User $user): bool
    {
        return $user->isClient();
    }

    public function reply(User $user, Review $review): bool
    {
        return $user->id === $review->provider_id;
    }
}