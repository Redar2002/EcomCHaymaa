<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Order> */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'number' => Order::generateNumber(),
            'customer_name' => fake()->name(),
            'phone' => '06'.fake()->numerify('########'),
            'email' => fake()->safeEmail(),
            'city' => 'Casablanca',
            'address' => '12 rue des Roses, Maârif',
            'status' => OrderStatus::Pending,
            'payment_method' => PaymentMethod::CashOnDelivery,
            'payment_status' => PaymentStatus::Pending,
            'subtotal' => 400,
            'shipping_fee' => 35,
            'total' => 435,
        ];
    }
}
