<?php

namespace Tests\Feature;

use App\Enums\Segment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders(): void
    {
        $this->product(['name' => 'Pyjama Vedette', 'is_featured' => true]);

        $this->get('/')->assertOk()->assertSee('Le confort')->assertSee('Pyjama Vedette');
    }

    public function test_catalog_lists_only_active_products(): void
    {
        $this->product(['name' => 'Pyjama Visible']);
        $this->product(['name' => 'Pyjama Cache', 'is_active' => false]);

        $this->get(route('shop.index'))->assertOk()->assertSee('Pyjama Visible')->assertDontSee('Pyjama Cache');
    }

    public function test_price_filter_uses_effective_price_on_sqlite(): void
    {
        $this->product(['name' => 'Article Cent', 'price' => 100]);
        $this->product(['name' => 'Article Promo', 'price' => 900, 'sale_price' => 250]);
        $this->product(['name' => 'Article Cher', 'price' => 1200]);

        $this->get(route('shop.index', ['prix_min' => 200, 'prix_max' => 1000]))
            ->assertOk()
            ->assertSee('Article Promo')
            ->assertDontSee('Article Cent')
            ->assertDontSee('Article Cher');
    }

    public function test_filters_by_segment_material_size_and_promo(): void
    {
        $this->product(['name' => 'Kids Velours', 'segment' => Segment::Kids, 'material' => 'velours'], ['4 ans' => 2]);
        $this->product(['name' => 'Femme Satin', 'segment' => Segment::Women, 'material' => 'satin', 'sale_price' => 100]);

        $this->get(route('shop.index', ['segment' => 'enfant']))->assertSee('Kids Velours')->assertDontSee('Femme Satin');
        $this->get(route('shop.index', ['matiere' => 'satin']))->assertSee('Femme Satin')->assertDontSee('Kids Velours');
        $this->get(route('shop.index', ['taille' => '4 ans']))->assertSee('Kids Velours')->assertDontSee('Femme Satin');
        $this->get(route('shop.index', ['promo' => 1]))->assertSee('Femme Satin')->assertDontSee('Kids Velours');
    }

    public function test_search_and_price_sort(): void
    {
        $this->product(['name' => 'Peignoir Zen', 'price' => 400]);
        $this->product(['name' => 'Pyjama Abricot', 'price' => 150]);
        $this->product(['name' => 'Pyjama Miel', 'price' => 300]);

        $this->get(route('shop.index', ['q' => 'pyjama', 'tri' => 'prix-desc']))
            ->assertSeeInOrder(['Pyjama Miel', 'Pyjama Abricot'])
            ->assertDontSee('Peignoir Zen');
    }

    public function test_active_filters_can_be_removed(): void
    {
        $this->get(route('shop.index', ['segment' => 'homme', 'promo' => 1]))
            ->assertOk()
            ->assertSee('Filtres actifs', false)
            ->assertSee(route('shop.index', ['promo' => 1]), false);
    }

    public function test_invalid_filter_values_are_ignored(): void
    {
        $this->get(route('shop.index', ['segment' => 'alien', 'prix_min' => 'abc', 'tri' => 'drop table', 'taille' => ['x']]))->assertOk();
    }

    public function test_product_page_shows_details_and_badges(): void
    {
        $product = $this->product(['name' => 'Pyjama Neuf', 'price' => 300, 'sale_price' => 240]);

        $this->get(route('products.show', $product))->assertOk()
            ->assertSee('Pyjama Neuf')
            ->assertSee('Nouveau')
            ->assertSee(format_mad(240), false)
            ->assertSee(format_mad(300), false);
    }

    public function test_old_product_has_no_new_badge(): void
    {
        $product = $this->product();
        $product->forceFill(['created_at' => now()->subDays(31)])->save();

        $this->assertFalse($product->fresh()->isNew());
    }

    public function test_inactive_product_page_returns_404(): void
    {
        $this->get(route('products.show', $this->product(['is_active' => false])))->assertNotFound();
    }

    public function test_static_pages_and_custom_404(): void
    {
        foreach (['pages.about', 'pages.faq', 'pages.terms', 'contact', 'tracking.index'] as $route) {
            $this->get(route($route))->assertOk();
        }
        $this->get('/page-inexistante')->assertNotFound()->assertSee('Page introuvable');
    }
}
