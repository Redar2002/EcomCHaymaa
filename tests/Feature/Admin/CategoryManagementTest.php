<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_category_with_image(): void
    {
        Storage::fake('public');

        $this->actingAs($this->admin())->post(route('admin.categories.store'), [
            'name' => 'Peignoirs & robes de chambre',
            'position' => 3,
            'is_featured' => '1',
            'image' => UploadedFile::fake()->image('cat.jpg'),
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::sole();
        $this->assertSame('peignoirs-robes-de-chambre', $category->slug);
        $this->assertTrue($category->is_featured);
        Storage::disk('public')->assertExists($category->image_path);
    }

    public function test_admin_can_update_category(): void
    {
        $category = $this->category(['name' => 'Ancien']);

        $this->actingAs($this->admin())->put(route('admin.categories.update', $category), ['name' => 'Nouveau nom', 'slug' => $category->slug, 'position' => 1])
            ->assertRedirect();

        $this->assertSame('Nouveau nom', $category->fresh()->name);
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $product = $this->product();
        $admin = $this->admin();

        $this->actingAs($admin)->delete(route('admin.categories.destroy', $product->category))->assertSessionHas('error');
        $this->assertModelExists($product->category);

        $empty = $this->category();
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $empty))->assertRedirect(route('admin.categories.index'));
        $this->assertModelMissing($empty);
    }
}
