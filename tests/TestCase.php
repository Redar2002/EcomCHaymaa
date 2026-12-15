<?php

namespace Tests;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    protected function admin(): User
    {
        return User::factory()->admin()->create();
    }

    /** @param array<string,int> $sizes */
    protected function product(array $attributes = [], array $sizes = ['S' => 5, 'M' => 5, 'L' => 5]): Product
    {
        return Product::factory()->withSizes($sizes)->create($attributes)->fresh();
    }

    protected function addToCart(Product $product, string $size = 'M', int $quantity = 1)
    {
        return $this->postJson(route('cart.store'), [
            'product_id' => $product->id,
            'size' => $size,
            'quantity' => $quantity,
        ]);
    }

    protected function checkoutData(array $overrides = []): array
    {
        return array_merge([
            'customer_name' => 'Salma Bennani',
            'phone' => '06 12 34 56 78',
            'email' => 'salma@example.com',
            'city' => 'Casablanca',
            'address' => '12 rue des Roses, Maârif',
            'payment_method' => 'cod',
        ], $overrides);
    }

    protected function category(array $attributes = []): Category
    {
        return Category::factory()->create($attributes);
    }
}
