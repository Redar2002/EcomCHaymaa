<?php

namespace Tests\Feature\Admin;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Mail\OrderConfirmed;
use App\Mail\OrderStatusUpdated;
use App\Models\Order;
use App\Models\ProductSize;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderManagementTest extends TestCase
{
    use RefreshDatabase;

    private function placedOrder(int $qty = 2): Order
    {
        $product = $this->product([], ['M' => 5]);
        $this->addToCart($product, 'M', $qty);
        $this->post(route('checkout.store'), $this->checkoutData());
        $this->flushSession();

        return Order::with('items')->sole();
    }

    public function test_admin_can_list_filter_and_view_orders(): void
    {
        $pending = Order::factory()->create(['customer_name' => 'Nadia Pending']);
        $delivered = Order::factory()->create(['customer_name' => 'Omar Livre', 'status' => OrderStatus::Delivered]);
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.orders.index', ['statut' => 'delivered']))
            ->assertOk()->assertSee('Omar Livre')->assertDontSee('Nadia Pending');
        $this->actingAs($admin)->get(route('admin.orders.index', ['q' => 'nadia']))
            ->assertSee('Nadia Pending')->assertDontSee('Omar Livre');
        $this->actingAs($admin)->get(route('admin.orders.index', ['du' => now()->addDay()->toDateString()]))
            ->assertDontSee($pending->number);
        $this->actingAs($admin)->get(route('admin.orders.show', $delivered))->assertOk()->assertSee($delivered->number);
    }

    public function test_status_change_notifies_customer_when_requested(): void
    {
        Mail::fake();
        $order = Order::factory()->create();

        $this->actingAs($this->admin())
            ->patch(route('admin.orders.status', $order), ['status' => 'confirmed', 'notify_customer' => '1'])
            ->assertSessionHas('success');

        $this->assertSame(OrderStatus::Confirmed, $order->fresh()->status);
        $this->assertNotNull($order->fresh()->confirmed_at);
        Mail::assertSent(OrderStatusUpdated::class, fn ($m) => $m->hasTo($order->email));
    }

    public function test_status_change_without_notification_sends_nothing(): void
    {
        Mail::fake();
        $order = Order::factory()->create();

        $this->actingAs($this->admin())->patch(route('admin.orders.status', $order), ['status' => 'confirmed']);

        Mail::assertNotSent(OrderStatusUpdated::class);
    }

    public function test_invalid_transition_is_refused(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::Delivered]);

        $this->actingAs($this->admin())->patch(route('admin.orders.status', $order), ['status' => 'pending'])->assertSessionHas('error');
        $this->assertSame(OrderStatus::Delivered, $order->fresh()->status);
    }

    public function test_cancellation_restocks_sizes(): void
    {
        Mail::fake();
        $order = $this->placedOrder(2);
        $item = $order->items->first();
        $stock = fn () => ProductSize::where('product_id', $item->product_id)->where('size', 'M')->value('stock');
        $this->assertSame(3, $stock());

        $this->actingAs($this->admin())->patch(route('admin.orders.status', $order), ['status' => 'cancelled']);

        $this->assertSame(5, $stock());
        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        $this->assertSame(PaymentStatus::Failed, $order->fresh()->payment_status);
    }

    public function test_delivery_marks_cash_on_delivery_as_paid(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::Shipped]);

        $this->actingAs($this->admin())->patch(route('admin.orders.status', $order), ['status' => 'delivered']);

        $this->assertSame(PaymentStatus::Paid, $order->fresh()->payment_status);
    }

    public function test_admin_can_resend_confirmation(): void
    {
        Mail::fake();
        $order = Order::factory()->create();
        $order->forceFill(['confirmation_sent_at' => now()->subDay()])->save();

        $this->actingAs($this->admin())->post(route('admin.orders.resend', $order))->assertSessionHas('success');

        Mail::assertSent(OrderConfirmed::class, 1);
    }

    public function test_customers_list_shows_order_count_and_total_spent(): void
    {
        $customer = User::factory()->create(['name' => 'Cliente Fidèle']);
        Order::factory()->count(2)->create(['user_id' => $customer->id, 'total' => 300]);
        Order::factory()->create(['user_id' => $customer->id, 'total' => 999, 'status' => OrderStatus::Cancelled]);

        $this->actingAs($this->admin())->get(route('admin.customers.index'))
            ->assertOk()->assertSee('Cliente Fidèle')->assertSee(format_mad(600), false);
    }
}
