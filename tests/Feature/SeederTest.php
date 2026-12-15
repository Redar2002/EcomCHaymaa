<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_data_is_seeded(): void
    {
        Storage::fake('public');
        $this->seed();

        $this->assertTrue(User::where('email', 'admin@bzhomewear.ma')->sole()->isAdmin());
        $this->assertFalse(User::where('email', 'client@bzhomewear.ma')->sole()->isAdmin());
        $this->assertSame(6, Category::count());
        $this->assertSame(30, Product::count());
        $this->assertSame(['enfant', 'femme', 'homme'], Product::distinct()->orderBy('segment')->pluck('segment')->map->value->all());
        $this->assertGreaterThan(0, Order::count());
        Storage::disk('public')->assertExists(Product::first()->images()->first()->path);

        $this->get('/')->assertOk();
        $this->get(route('products.show', Product::first()))->assertOk();
    }
}
