<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Exceptions\InsufficientStockException;
use App\Models\Order;
use App\Models\ProductSize;
use App\Models\User;
use App\Services\Cart\CartService;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
    }

    private function stock(int $productId, string $size): int
    {
        return ProductSize::where('product_id', $productId)->where('size', $size)->value('stock');
    }

    public function test_checkout_redirects_to_cart_when_empty(): void
    {
        $this->get(route('checkout.create'))->assertRedirect(route('cart.index'));
    }

    public function test_order_is_placed_with_server_side_prices_and_stock_is_decremented(): void
    {
        $product = $this->product(['price' => 300, 'sale_price' => 250], ['M' => 5]);
        $this->addToCart($product, 'M', 2);

        // Tentative de manipulation : les prix envoyés par le client sont ignorés.
        $response = $this->post(route('checkout.store'), $this->checkoutData(['subtotal' => 1, 'total' => 1, 'unit_price' => 1]));

        $order = Order::with('items')->sole();
        $response->assertRedirect(route('checkout.success', $order));

        $this->assertSame('500.00', $order->subtotal);
        $this->assertSame('0.00', $order->shipping_fee); // 500 MAD = seuil de livraison offerte
        $this->assertSame('500.00', $order->total);
        $this->assertSame('250.00', $order->items->first()->unit_price);
        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame(PaymentMethod::CashOnDelivery, $order->payment_method);
        $this->assertSame('0612345678', $order->phone);
        $this->assertSame(3, $this->stock($product->id, 'M'));
        $this->assertSame([], session(CartService::SESSION_KEY, []));
    }

    public function test_order_number_has_expected_format(): void
    {
        $this->addToCart($this->product(), 'M');
        $this->post(route('checkout.store'), $this->checkoutData());

        $this->assertMatchesRegularExpression('/^BZ-'.now()->format('Ymd').'-[A-Z2-9]{5}$/', Order::sole()->number);
    }

    public function test_free_shipping_above_threshold(): void
    {
        $this->addToCart($this->product(['price' => 260]), 'M', 2);
        $this->post(route('checkout.store'), $this->checkoutData());

        $this->assertSame('0.00', Order::sole()->shipping_fee);
        $this->assertSame('520.00', Order::sole()->total);
    }

    public function test_insufficient_stock_rolls_back_everything(): void
    {
        $a = $this->product([], ['M' => 5]);
        $b = $this->product([], ['S' => 2]);
        $this->addToCart($a, 'M', 2);
        $this->addToCart($b, 'S', 2);

        // Le stock de B baisse entre l'ajout au panier et la validation.
        ProductSize::where('product_id', $b->id)->update(['stock' => 1]);

        $this->post(route('checkout.store'), $this->checkoutData())
            ->assertRedirect(route('cart.index'))
            ->assertSessionHas('error');

        $this->assertSame(0, Order::count());
        $this->assertSame(5, $this->stock($a->id, 'M'));
        $this->assertSame(1, $this->stock($b->id, 'S'));
        Mail::assertNothingSent();
    }

    public function test_order_service_throws_when_stock_is_insufficient(): void
    {
        $product = $this->product([], ['M' => 1]);
        $this->addToCart($product, 'M', 1);
        $lines = app(CartService::class)->lines();
        ProductSize::where('product_id', $product->id)->update(['stock' => 0]);

        $this->expectException(InsufficientStockException::class);
        app(OrderService::class)->place($lines, $this->checkoutData(), PaymentMethod::CashOnDelivery);
    }

    public function test_invalid_moroccan_phone_is_rejected(): void
    {
        $this->addToCart($this->product(), 'M');

        $this->post(route('checkout.store'), $this->checkoutData(['phone' => '0812']))
            ->assertSessionHasErrors('phone');
        $this->assertSame(0, Order::count());
    }

    public function test_free_text_city_is_accepted(): void
    {
        $this->addToCart($this->product(), 'M');
        $this->post(route('checkout.store'), $this->checkoutData(['city' => '__other', 'city_other' => 'Azrou']));

        $this->assertSame('Azrou', Order::sole()->city);
    }

    public function test_logged_in_customer_order_is_linked_to_account(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $this->addToCart($this->product(), 'M');
        $this->post(route('checkout.store'), $this->checkoutData());

        $this->assertSame($user->id, Order::sole()->user_id);
    }

    public function test_success_page_is_private_to_the_session_that_ordered(): void
    {
        $this->addToCart($this->product(), 'M');
        $this->post(route('checkout.store'), $this->checkoutData());
        $order = Order::sole();

        $this->get(route('checkout.success', $order))->assertOk()->assertSee($order->number);

        $this->flushSession();
        $this->get(route('checkout.success', $order))->assertNotFound();
    }

    public function test_checkout_page_displays_cart_summary(): void
    {
        $this->addToCart($this->product(['name' => 'Pyjama Douceur', 'price' => 199]), 'M');

        $this->get(route('checkout.create'))->assertOk()
            ->assertSee('Pyjama Douceur')
            ->assertSee('Paiement à la livraison')
            ->assertSee(format_mad(234), false);
    }
}
