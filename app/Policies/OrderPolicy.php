<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function view(User $user, Order $order): bool
    {
        return $user->isAdmin() || $user->isStaff() || $order->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true; // Any authenticated user can create orders
    }

    public function update(User $user, Order $order): bool
    {
        return $user->isAdmin() || $user->isStaff();
    }

    public function delete(User $user, Order $order): bool
    {
        return $user->isAdmin();
    }

    public function restore(User $user, Order $order): bool
    {
        return $user->isAdmin();
    }

    public function forceDelete(User $user, Order $order): bool
    {
        return $user->isAdmin();
    }
}
