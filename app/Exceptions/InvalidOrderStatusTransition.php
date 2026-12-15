<?php

namespace App\Exceptions;

use App\Enums\OrderStatus;
use RuntimeException;

class InvalidOrderStatusTransition extends RuntimeException
{
    public function __construct(OrderStatus $from, OrderStatus $to)
    {
        parent::__construct("Impossible de passer la commande de « {$from->label()} » à « {$to->label()} ».");
    }
}
