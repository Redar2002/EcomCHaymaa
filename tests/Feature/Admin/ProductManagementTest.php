<?php

namespace Tests\Feature\Admin;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductManagementTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Pyjama Coton Bio',
            'category_id' => $this->category()->id,
            'segment' => 'femme',
            'material' => 'coton',
            'description' => 'Très doux.',
            'price' => '349,90',
            'sale_price' => '',
            'is_active' => '1',
            'is_featured' => '1',
            'sizes' => [['size' => 'S', 'stock' => 3], ['size' => 'M', 'stock' => 7], ['size' => '', 'stock' => '']],
        ], $overrides);
    }

    public function test_admin_can_create_product_with_sizes_and_images(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin())->post(route('admin.products.store'), $this->payload([
            'images' => [UploadedFile::fake()->image('face.jpg', 800, 1000), UploadedFile::fake()->image('dos.png')],
        ]));

        $product = Product::with(['sizes', 'images'])->sole();
        $response->assertRedirect(route('admin.products.edit', $product));
        $this->assertSame('pyjama-coton-bio', $product->slug);
        $this->assertSame('349.90', $product->price);
        $this->assertTrue($product->is_featured);
        $this->assertSame(['S' => 3, 'M' => 7], $product->sizes->pluck('stock', 'size')->all());
        $this->assertCount(2, $product->images);
        $product->images->each(fn ($image) => Storage::disk('public')->assertExists($image->path));
    }

    public function test_upload_rejects_non_images(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post(route('admin.products.store'), $this->payload([
            'images' => [UploadedFile::fake()->create('virus.php', 10, 'application/x-php')],
        ]))->assertSessionHasErrors('images.0');

        $this->assertSame(0, Product::count());
    }

    public function test_validation_requires_sale_price_below_price_and_sizes(): void
    {
        $this->actingAs($this->admin())->post(route('admin.products.store'), $this->payload(['sale_price' => '400', 'sizes' => []]))
            ->assertSessionHasErrors(['sale_price', 'sizes']);
    }

    public function test_admin_can_update_price_and_sync_sizes(): void
    {
        $product = $this->product(['price' => 200], ['S' => 1, 'M' => 1]);

        $this->actingAs($this->admin())->put(route('admin.products.update', $product), $this->payload([
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => '250',
            'sale_price' => '199',
            'sizes' => [['size' => 'M', 'stock' => 9], ['size' => 'XL', 'stock' => 2]],
        ]))->assertRedirect();

        $product->refresh()->load('sizes');
        $this->assertSame('250.00', $product->price);
        $this->assertSame(199.0, $product->currentPrice());
        $this->assertSame(['M' => 9, 'XL' => 2], $product->sizes->pluck('stock', 'size')->all());
    }

    public function test_admin_can_delete_product_and_its_images(): void
    {
        Storage::fake('public');
        $product = $this->product();
        Storage::disk('public')->put('products/x.jpg', 'img');
        $product->images()->create(['path' => 'products/x.jpg']);

        $this->actingAs($this->admin())->delete(route('admin.products.destroy', $product))->assertRedirect(route('admin.products.index'));

        $this->assertModelMissing($product);
        Storage::disk('public')->assertMissing('products/x.jpg');
    }

    public function test_admin_can_delete_a_single_image(): void
    {
        Storage::fake('public');
        $product = $this->product();
        Storage::disk('public')->put('products/a.jpg', 'img');
        $image = $product->images()->create(['path' => 'products/a.jpg']);

        $this->actingAs($this->admin())->delete(route('admin.products.images.destroy', [$product, $image]))->assertRedirect();

        $this->assertModelMissing($image);
        Storage::disk('public')->assertMissing('products/a.jpg');
    }

    public function test_index_search_and_filters(): void
    {
        $this->product(['name' => 'Peignoir Nuage']);
        $this->product(['name' => 'Pyjama Lune', 'is_active' => false]);

        $admin = $this->admin();
        $this->actingAs($admin)->get(route('admin.products.index', ['q' => 'nuage']))->assertSee('Peignoir Nuage')->assertDontSee('Pyjama Lune');
        $this->actingAs($admin)->get(route('admin.products.index', ['statut' => 'inactif']))->assertSee('Pyjama Lune')->assertDontSee('Peignoir Nuage');
        $this->actingAs($admin)->get(route('admin.products.create'))->assertOk();
    }
}
