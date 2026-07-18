<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ProductReview;

class ReviewPolicy
{
    public function viewAny(User $user): bool { return true; }

    public function view(User $user, ProductReview $review): bool { return true; }

    public function create(User $user): bool { return true; }

    public function update(User $user, ProductReview $review): bool
    {
        return $user->is_admin || $user->id === $review->user_id;
    }

    public function delete(User $user, ProductReview $review): bool
    {
        return $user->is_admin || $user->id === $review->user_id;
    }

    public function approve(User $user): bool { return $user->is_admin; }
}