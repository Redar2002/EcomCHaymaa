<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImportPhotosTest extends TestCase
{
    use RefreshDatabase;

    public function test_photos_are_attached_per_category_and_placeholders_replaced(): void
    {
        Storage::fake('public');
        $category = $this->category(['slug' => 'pyjamas']);
        $product = $this->product(['category_id' => $category->id, 'slug' => 'pyjama-test']);
        $product->images()->create(['path' => 'products/pyjama-test-1.svg', 'alt' => 'x', 'position' => 1]);
        Storage::disk('public')->put('products/pyjama-test-1.svg', '<svg/>');

        $dir = storage_path('framework/testing/photos-'.uniqid());
        File::ensureDirectoryExists($dir.'/pyjamas');
        foreach (['01.jpg', '02.jpg'] as $name) {
            $fake = UploadedFile::fake()->image($name, 400, 500);
            File::copy($fake->getPathname(), $dir.'/pyjamas/'.$name);
        }

        $this->artisan('shop:import-photos', ['dir' => $dir, '--replace' => true])->assertSuccessful();

        $images = $product->fresh()->images;
        $this->assertCount(2, $images);
        $this->assertTrue($images->every(fn ($img) => str_ends_with($img->path, '.jpg')));
        Storage::disk('public')->assertMissing('products/pyjama-test-1.svg');
        Storage::disk('public')->assertExists($images->first()->path);
        $this->assertNotNull($category->fresh()->image_path);

        File::deleteDirectory($dir);
    }

    public function test_missing_directory_fails(): void
    {
        $this->artisan('shop:import-photos', ['dir' => '/dossier/inexistant'])->assertFailed();
    }
}
