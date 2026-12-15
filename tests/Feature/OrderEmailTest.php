<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Mail\NewOrderAdmin;
use App\Mail\OrderConfirmed;
use App\Mail\OrderStatusUpdated;
use App\Models\Order;
use App\Services\OrderNotifier;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class OrderEmailTest extends TestCase
{
    use RefreshDatabase;

    private function placeOrder(): Order
    {
        $this->addToCart($this->product(), 'M');
        $this->post(route('checkout.store'), $this->checkoutData());

        return Order::sole();
    }

    /** Remplace le mailer par un mailer qui échoue comme un SMTP indisponible. */
    private function failingMailer(): void
    {
        Mail::shouldReceive('to')->andThrow(new TransportException('Connexion SMTP impossible'));
    }

    public function test_confirmation_is_sent_after_order_is_saved(): void
    {
        Mail::fake();
        $order = $this->placeOrder();

        Mail::assertSent(OrderConfirmed::class, fn (OrderConfirmed $mail) => $mail->hasTo('salma@example.com') && $mail->order->is($order));
        $this->assertNotNull($order->confirmation_sent_at);
        $this->assertSame(1, $order->confirmation_attempts);
    }

    public function test_confirmation_email_renders_html_and_text_with_tracking_link(): void
    {
        $order = Order::factory()->create();
        $order->items()->create(['product_name' => 'Pyjama Test', 'size' => 'M', 'unit_price' => 200, 'quantity' => 2, 'line_total' => 400]);

        $mail = new OrderConfirmed($order->fresh('items'));
        $mail->assertSeeInHtml($order->number);
        $mail->assertSeeInHtml('Pyjama Test');
        $mail->assertSeeInText($order->number);
        $mail->assertSeeInText('suivi-commande');
    }

    public function test_no_email_when_order_fails(): void
    {
        Mail::fake();
        $this->addToCart($this->product(), 'M');
        $this->post(route('checkout.store'), $this->checkoutData(['email' => 'pas-un-email']));

        $this->assertSame(0, Order::count());
        Mail::assertNothingSent();
    }

    public function test_smtp_failure_keeps_order_and_logs_error(): void
    {
        Log::spy();
        $this->failingMailer();

        $order = $this->placeOrder();

        $this->assertNull($order->confirmation_sent_at);
        $this->assertSame(1, $order->confirmation_attempts);
        $this->assertStringContainsString('SMTP', $order->confirmation_error);
        $this->assertSame(OrderStatus::Pending, $order->status);
        Log::shouldHaveReceived('error')->withArgs(fn ($message) => str_contains($message, 'confirmation'))->atLeast()->once();
    }

    public function test_confirmation_is_never_sent_twice(): void
    {
        Mail::fake();
        $order = $this->placeOrder();
        $notifier = app(OrderNotifier::class);

        $this->assertFalse($notifier->sendConfirmation($order));
        $this->assertFalse($notifier->sendConfirmation($order->fresh()));

        Mail::assertSentCount(1);
    }

    public function test_scheduled_retry_sends_pending_confirmations(): void
    {
        Mail::fake();
        $pending = Order::factory()->create(['created_at' => now()->subMinutes(20)]);
        $sent = Order::factory()->create(['created_at' => now()->subMinutes(20)]);
        $sent->forceFill(['confirmation_sent_at' => now()])->save();
        $cancelled = Order::factory()->create(['status' => OrderStatus::Cancelled, 'created_at' => now()->subMinutes(20)]);

        $this->artisan('orders:send-confirmations')->assertSuccessful();

        Mail::assertSent(OrderConfirmed::class, 1);
        Mail::assertSent(OrderConfirmed::class, fn ($m) => $m->order->is($pending));
        $this->assertNotNull($pending->fresh()->confirmation_sent_at);
        $this->assertNull($cancelled->fresh()->confirmation_sent_at);
    }

    public function test_manual_retry_command_for_a_given_order(): void
    {
        Mail::fake();
        $order = Order::factory()->create();

        $this->artisan('orders:send-confirmations', ['number' => $order->number])
            ->expectsOutputToContain('Confirmation envoyée')
            ->assertSuccessful();

        // Déjà envoyée : il faut --force pour renvoyer.
        $this->artisan('orders:send-confirmations', ['number' => $order->number])->expectsOutputToContain('--force');
        $this->artisan('orders:send-confirmations', ['number' => $order->number, '--force' => true])->assertSuccessful();

        Mail::assertSent(OrderConfirmed::class, 2);
        $this->artisan('orders:send-confirmations', ['number' => 'BZ-INCONNU'])->assertFailed();
    }

    public function test_retry_is_scheduled_every_fifteen_minutes(): void
    {
        $this->artisan('schedule:list')->expectsOutputToContain('orders:send-confirmations')->assertSuccessful();

        $event = collect(app(Schedule::class)->events())
            ->first(fn ($e) => str_contains($e->command, 'orders:send-confirmations'));
        $this->assertSame('*/15 * * * *', $event->expression);
    }

    public function test_admin_is_notified_of_new_orders_when_configured(): void
    {
        Mail::fake();
        config(['shop.admin_email' => 'boss@bzhomewear.ma']);
        $this->placeOrder();

        Mail::assertSent(NewOrderAdmin::class, fn ($m) => $m->hasTo('boss@bzhomewear.ma'));
    }

    public function test_admin_is_not_notified_when_not_configured(): void
    {
        Mail::fake();
        config(['shop.admin_email' => null]);
        $this->placeOrder();

        Mail::assertNotSent(NewOrderAdmin::class);
    }

    public function test_status_email_failure_is_not_blocking(): void
    {
        $order = Order::factory()->create();
        Mail::shouldReceive('to')->andThrow(new RuntimeException('boom'));

        $this->assertFalse(app(OrderNotifier::class)->notifyStatusChange($order));
    }

    public function test_status_update_email_content(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::Shipped]);
        (new OrderStatusUpdated($order))->assertSeeInHtml('Expédiée');
    }
}
