<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_requires_authentication(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('account.orders.index'))->assertRedirect(route('login'));
    }

    public function test_customer_sees_own_orders_only(): void
    {
        $user = User::factory()->create();
        $mine = Order::factory()->create(['user_id' => $user->id]);
        $other = Order::factory()->create(['user_id' => User::factory()->create()->id]);

        $this->actingAs($user)->get(route('account.orders.index'))
            ->assertOk()->assertSee($mine->number)->assertDontSee($other->number);
    }

    public function test_customer_cannot_view_another_customers_order(): void
    {
        $user = User::factory()->create();
        $other = Order::factory()->create(['user_id' => User::factory()->create()->id]);
        $guest = Order::factory()->create(['user_id' => null]);

        $this->actingAs($user)->get(route('account.orders.show', $other))->assertNotFound();
        $this->actingAs($user)->get(route('account.orders.show', $guest))->assertNotFound();
    }

    public function test_customer_can_view_own_order_detail(): void
    {
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)->get(route('account.orders.show', $order))->assertOk()->assertSee($order->number);
    }

    public function test_dashboard_shows_stats(): void
    {
        $user = User::factory()->create(['name' => 'Salma']);
        Order::factory()->create(['user_id' => $user->id, 'total' => 435]);

        $this->actingAs($user)->get(route('dashboard'))->assertOk()->assertSee('Salma')->assertSee(format_mad(435), false);
    }

    public function test_profile_phone_is_validated_and_normalized(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch(route('profile.update'), ['name' => 'A B', 'email' => $user->email, 'phone' => 'abc'])
            ->assertSessionHasErrors('phone');

        $this->actingAs($user)->patch(route('profile.update'), ['name' => 'A B', 'email' => $user->email, 'phone' => '+212 7 11 22 33 44'])
            ->assertSessionHasNoErrors();
        $this->assertSame('0711223344', $user->fresh()->phone);
    }
}
