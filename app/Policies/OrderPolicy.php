<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Order $order): bool
    {
        return $user->id === $order->user_id || $user->isAdmin() || $user->id === $order->rider_id;
    }

    public function cancel(User $user, Order $order): bool
    {
        return ($user->id === $order->user_id && $order->canBeCancelledByCustomer()) || $user->isAdmin();
    }

    public function updateStatus(User $user, Order $order): bool
    {
        return $user->isAdmin() || ($user->isRider() && $user->id === $order->rider_id);
    }
}
