<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Order;

class OrderPolicy
{
    public function update(User $user, Order $order)
    {
        return $user->id === $order->user_id;
    }

    public function delete(User $user, Order $order)
    {
        return $user->id === $order->user_id;
    }

    public function show(User $user, Order $order)
    {
        return $user->id === $order->user_id;
    }

    public function change(User $user, Order $order)
    {
        return $user->id === $order->user_id;
    }
}
