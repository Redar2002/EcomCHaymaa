<?php

namespace Database\Factories;

use App\Enums\Segment;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => 'Pyjama '.fake()->unique()->words(2, true),
            'description' => fake()->paragraph(),
            'segment' => Segment::Women,
            'material' => 'coton',
            'price' => 299,
            'sale_price' => null,
            'is_featured' => false,
            'is_active' => true,
        ];
    }

    public function onSale(float $salePrice): static
    {
        return $this->state(fn () => ['sale_price' => $salePrice]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['is_active' => false]);
    }

    /** @param array<string,int> $sizes */
    public function withSizes(array $sizes = ['S' => 5, 'M' => 5, 'L' => 5]): static
    {
        return $this->afterCreating(function (Product $product) use ($sizes) {
            $i = 0;
            foreach ($sizes as $size => $stock) {
                $product->sizes()->create(['size' => $size, 'stock' => $stock, 'position' => $i++]);
            }
        });
    }
}
