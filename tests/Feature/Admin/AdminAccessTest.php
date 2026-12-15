<?php

namespace Tests\Feature\Admin;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public static function adminUrls(): array
    {
        return [['/admin'], ['/admin/produits'], ['/admin/categories'], ['/admin/commandes'], ['/admin/clients'], ['/admin/messages']];
    }

    #[DataProvider('adminUrls')]
    public function test_guests_are_redirected_to_login(string $url): void
    {
        $this->get($url)->assertRedirect(route('login'));
    }

    #[DataProvider('adminUrls')]
    public function test_customers_are_forbidden(string $url): void
    {
        $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
    }

    public function test_admin_can_access_dashboard(): void
    {
        $this->product(['name' => 'Pyjama Stock Bas'], ['M' => 2]);

        $this->actingAs($this->admin())->get('/admin')->assertOk()
            ->assertSee('Tableau de bord')
            ->assertSee('Ventes des 14 derniers jours')
            ->assertSee('Pyjama Stock Bas');
    }

    public function test_gate_matches_role(): void
    {
        $this->assertTrue(Gate::forUser($this->admin())->allows('access-admin'));
        $this->assertFalse(Gate::forUser(User::factory()->create())->allows('access-admin'));
    }

    public function test_role_cannot_be_mass_assigned(): void
    {
        $user = User::create(['name' => 'Pirate', 'email' => 'p@example.com', 'password' => 'secret123', 'role' => 'admin']);
        $this->assertSame(UserRole::Customer, $user->fresh()->role);

        $this->post('/register', [
            'name' => 'Pirate 2', 'email' => 'p2@example.com', 'role' => 'admin',
            'password' => 'password', 'password_confirmation' => 'password',
        ]);
        $this->assertSame(UserRole::Customer, User::where('email', 'p2@example.com')->first()->role);
    }

    public function test_admin_login_redirects_to_admin(): void
    {
        $admin = $this->admin();

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect(route('admin.dashboard', absolute: false));
    }
}
