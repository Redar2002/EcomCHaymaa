<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OrderPolicy
{
    /** Un client ne voit que ses propres commandes (404 pour ne rien révéler). */
    public function view(User $user, Order $order): Response
    {
        return $order->user_id !== null && $order->user_id === $user->id
            ? Response::allow()
            : Response::denyAsNotFound();
    }
}
