<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Order;

class OrderPolicy
{
    public function viewAny(User $user): bool { return $user->is_admin; }
    public function view(User $user, Order $order): bool
    {
        return $user->is_admin || $user->id === $order->user_id;
    }
    public function create(User $user): bool { return true; }
    public function update(User $user, Order $order): bool { return $user->is_admin; }
    public function delete(User $user, Order $order): bool { return $user->is_admin; }
    public function updateStatus(User $user): bool { return $user->is_admin; }
}