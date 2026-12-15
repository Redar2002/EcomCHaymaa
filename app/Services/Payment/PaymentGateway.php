<?php

namespace App\Services\Payment;

use App\Enums\PaymentMethod;
use App\Models\Order;

interface PaymentGateway
{
    public function method(): PaymentMethod;

    /** Lance le paiement d'une commande enregistrée. */
    public function process(Order $order): PaymentResult;
}
