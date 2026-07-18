<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Coupon;
use App\Models\Banner;

class AdminPolicy
{
    public function viewAny(User $user): bool { return $user->is_admin; }
    public function view(User $user): bool { return $user->is_admin; }
    public function create(User $user): bool { return $user->is_admin; }
    public function update(User $user): bool { return $user->is_admin; }
    public function delete(User $user): bool { return $user->is_admin; }
}