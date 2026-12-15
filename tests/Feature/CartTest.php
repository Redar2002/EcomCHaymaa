<?php

namespace Tests\Feature;

use App\Services\Cart\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_can_be_added_to_cart_via_ajax(): void
    {
        $product = $this->product(['price' => 200]);

        $this->addToCart($product, 'M', 2)
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('cart.count', 2)
            ->assertJsonPath('cart.subtotal', 400);

        $this->assertSame([$product->id.':M' => 2], session(CartService::SESSION_KEY));
    }

    public function test_session_stores_only_ids_sizes_and_quantities(): void
    {
        $product = $this->product();
        $this->addToCart($product, 'S');

        $raw = session(CartService::SESSION_KEY);
        $this->assertSame([$product->id.':S'], array_keys($raw));
        $this->assertIsInt($raw[$product->id.':S']);
    }

    public function test_unknown_size_is_rejected(): void
    {
        $this->addToCart($this->product(), 'XXXL')->assertStatus(422)->assertJsonPath('ok', false);
    }

    public function test_out_of_stock_size_is_rejected(): void
    {
        $product = $this->product([], ['M' => 0]);

        $this->addToCart($product, 'M')->assertStatus(422);
        $this->assertEmpty(session(CartService::SESSION_KEY, []));
    }

    public function test_quantity_is_capped_at_ten_per_item(): void
    {
        $product = $this->product([], ['M' => 50]);

        $this->addToCart($product, 'M', 8)->assertOk();
        $this->addToCart($product, 'M', 8)->assertOk()->assertJsonPath('cart.count', 10);
        $this->addToCart($product, 'M', 1)->assertStatus(422);

        $this->addToCart($product, 'M', 11)->assertStatus(422)->assertJsonValidationErrors('quantity');
    }

    public function test_quantity_is_capped_by_available_stock(): void
    {
        $product = $this->product([], ['M' => 3]);

        $this->addToCart($product, 'M', 5)->assertOk()->assertJsonPath('cart.count', 3);
    }

    public function test_line_can_be_updated_and_removed(): void
    {
        $product = $this->product();
        $this->addToCart($product, 'M');
        $key = $product->id.':M';

        $this->patch(route('cart.update', $key), ['quantity' => 4])->assertRedirect();
        $this->assertSame(4, session(CartService::SESSION_KEY)[$key]);

        $this->delete(route('cart.destroy', $key))->assertRedirect();
        $this->assertSame([], session(CartService::SESSION_KEY));
    }

    public function test_prices_are_always_recalculated_from_database(): void
    {
        $product = $this->product(['price' => 300]);
        $this->addToCart($product, 'M', 2);

        $product->update(['sale_price' => 250]);

        $this->get(route('cart.index'))->assertOk()->assertSee(format_mad(500), false);
        $this->assertSame(500.0, app(CartService::class)->summary()->subtotal);
    }

    public function test_deactivated_products_are_dropped_from_cart(): void
    {
        $product = $this->product();
        $this->addToCart($product, 'M');
        $product->update(['is_active' => false]);

        $this->assertTrue(app(CartService::class)->summary()->isEmpty());
        $this->assertSame([], session(CartService::SESSION_KEY));
    }

    public function test_shipping_fee_applies_below_threshold_and_is_free_above(): void
    {
        $product = $this->product(['price' => 200], ['M' => 10]);

        $this->addToCart($product, 'M', 2);
        $summary = app(CartService::class)->summary();
        $this->assertSame(35.0, $summary->shipping);
        $this->assertSame(435.0, $summary->total());
        $this->assertSame(100.0, $summary->remainingForFreeShipping());
        $this->assertSame(80, $summary->freeShippingProgress());

        $this->addToCart($product, 'M', 1);
        $summary = app(CartService::class)->summary();
        $this->assertSame(0.0, $summary->shipping);
        $this->assertTrue($summary->hasFreeShipping());
    }

    public function test_cart_page_shows_free_shipping_progress(): void
    {
        $this->addToCart($this->product(['price' => 200]), 'M');

        $this->get(route('cart.index'))->assertOk()
            ->assertSee('pour profiter de la livraison gratuite')
            ->assertSee(format_mad(300), false);
    }
}
