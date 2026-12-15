<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_lookup_with_number_and_phone_redirects_to_signed_page(): void
    {
        $order = Order::factory()->create(['phone' => '0612345678']);

        $response = $this->post(route('tracking.lookup'), ['number' => strtolower($order->number), 'phone' => '+212 6 12 34 56 78']);

        $response->assertRedirect();
        $this->assertStringContainsString('signature=', $response->headers->get('Location'));
        $this->get($response->headers->get('Location'))->assertOk()->assertSee($order->number)->assertSee('En attente');
    }

    public function test_wrong_phone_does_not_reveal_order(): void
    {
        $order = Order::factory()->create(['phone' => '0612345678']);

        $this->from(route('tracking.index'))
            ->post(route('tracking.lookup'), ['number' => $order->number, 'phone' => '0699999999'])
            ->assertRedirect(route('tracking.index'))
            ->assertSessionHasErrors('number');
    }

    public function test_unsigned_tracking_url_is_forbidden(): void
    {
        $order = Order::factory()->create();

        $this->get(route('tracking.show', $order))->assertForbidden();
    }

    public function test_signed_link_from_email_shows_timeline(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::Shipped, 'confirmed_at' => now(), 'shipped_at' => now()]);

        $this->get($order->trackingUrl())->assertOk()->assertSee('Expédiée')->assertSee('Livrée');
    }

    public function test_tracking_lookup_is_rate_limited(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post(route('tracking.lookup'), ['number' => 'BZ-X', 'phone' => '0612345678']);
        }
        $this->post(route('tracking.lookup'), ['number' => 'BZ-X', 'phone' => '0612345678'])->assertStatus(429);
    }
}
