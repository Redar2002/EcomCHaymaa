<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImportProductsTest extends TestCase
{
    use RefreshDatabase;

    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->dir = storage_path('framework/testing/catalogue-'.uniqid());
        File::ensureDirectoryExists($this->dir.'/photos');
        $this->category(['slug' => 'pyjamas', 'name' => 'Pyjamas']);
        $this->category(['slug' => 'peignoirs', 'name' => 'Peignoirs & robes de chambre']);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->dir);
        parent::tearDown();
    }

    private function csv(string $body): string
    {
        // Format Excel français : BOM, point-virgule, Windows-1252 accepté aussi
        File::put($this->dir.'/produits.csv', "\xEF\xBB\xBFnom;categorie;pour;matiere;prix;prix_promo;tailles;photos;description;vedette;actif\r\n".$body);

        return $this->dir.'/produits.csv';
    }

    public function test_it_creates_products_with_sizes_and_photos_and_removes_demo_products(): void
    {
        $fake = UploadedFile::fake()->image('rose.jpg', 400, 500);
        File::copy($fake->getPathname(), $this->dir.'/photos/rose.jpg');
        $demo = $this->product(['name' => 'Pyjama satin Rose Poudré']); // nom d'un produit de démonstration

        $file = $this->csv("Pyjama Rose Réel;Pyjamas;Femme;Satin;449,00;379;S=5, M=8;rose.jpg;Très doux.;oui;oui\r\n"
            ."Peignoir Nuage;peignoirs;femme;polaire;399 MAD;;Taille unique=10;;;non;\r\n");

        $this->artisan('shop:import-products', ['fichier' => $file, '--supprimer-demo' => true])->assertSuccessful();

        $rose = Product::where('name', 'Pyjama Rose Réel')->firstOrFail();
        $this->assertSame(449.0, (float) $rose->price);
        $this->assertSame(379.0, (float) $rose->sale_price);
        $this->assertTrue($rose->is_featured);
        $this->assertSame(['S' => 5, 'M' => 8], $rose->sizes->pluck('stock', 'size')->all());
        $this->assertCount(1, $rose->images);
        Storage::disk('public')->assertExists($rose->images->first()->path);

        $robe = Product::where('name', 'Peignoir Nuage')->firstOrFail();
        $this->assertSame('peignoirs', $robe->category->slug);
        $this->assertSame(10, $robe->sizes->first()->stock);

        $this->assertModelMissing($demo);
    }

    public function test_reimport_updates_existing_product(): void
    {
        $file = $this->csv("Pyjama Rose;pyjamas;femme;satin;449;;M=2;;;;\r\n");
        $this->artisan('shop:import-products', ['fichier' => $file])->assertSuccessful();
        $file = $this->csv("Pyjama Rose;pyjamas;femme;satin;399;;M=9, L=1;;;;\r\n");
        $this->artisan('shop:import-products', ['fichier' => $file])->assertSuccessful();

        $this->assertSame(1, Product::count());
        $product = Product::first();
        $this->assertSame(399.0, (float) $product->price);
        $this->assertSame(['M' => 9, 'L' => 1], $product->sizes->pluck('stock', 'size')->all());
    }

    public function test_invalid_rows_are_reported_and_simulation_writes_nothing(): void
    {
        $file = $this->csv("Sans catégorie;inconnue;femme;coton;100;;M=1;;;;\r\nBon produit;pyjamas;homme;coton;100;;M=1;;;;\r\n");

        $this->artisan('shop:import-products', ['fichier' => $file, '--simulation' => true])
            ->expectsOutputToContain('inconnue')
            ->assertFailed();
        $this->assertSame(0, Product::count());
    }

    public function test_template_is_generated(): void
    {
        $file = $this->dir.'/modele/produits.csv';
        $this->artisan('shop:import-products', ['fichier' => $file, '--modele' => true])->assertSuccessful();
        $this->assertFileExists($file);
        $this->assertDirectoryExists($this->dir.'/modele/photos');
    }
}
