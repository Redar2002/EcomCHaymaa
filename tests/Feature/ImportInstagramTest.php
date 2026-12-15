<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImportInstagramTest extends TestCase
{
    use RefreshDatabase;

    private string $dir;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->dir = storage_path('framework/testing/insta-'.uniqid());
        File::ensureDirectoryExists($this->dir.'/bz.homewear');
        $this->category(['slug' => 'pyjamas', 'name' => 'Pyjamas']);
        $this->category(['slug' => 'peignoirs', 'name' => 'Peignoirs & robes de chambre']);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->dir);
        parent::tearDown();
    }

    private function instaPost(string $stamp, array $suffixes, ?string $caption): void
    {
        foreach ($suffixes as $suffix) {
            $fake = UploadedFile::fake()->image('p.jpg', 300, 400);
            File::copy($fake->getPathname(), "{$this->dir}/bz.homewear/{$stamp}{$suffix}.jpg");
        }
        if ($caption !== null) {
            File::put("{$this->dir}/bz.homewear/{$stamp}.txt", $caption);
        }
    }

    public function test_it_turns_instaloader_posts_into_an_importable_catalogue(): void
    {
        $this->instaPost('2026-11-02_18-00-00_UTC', ['_1', '_2'], "✨ Pyjama satin Rose ✨\nPrix : 399dh au lieu de 450 DH\nDispo S M L #pyjama #bzhomewear");
        $this->instaPost('2026-10-01_10-00-00_UTC', [''], "Peignoir polaire enfant 🧸\n249 dhs\n@bz.homewear");
        $this->instaPost('2026-09-01_10-00-00_UTC', [''], null);
        File::put("{$this->dir}/bz.homewear/2026-09-01_10-00-00_UTC_profile_pic.jpg", 'x');

        $out = $this->dir.'/catalogue';
        $this->artisan('shop:from-instagram', ['dossier' => $this->dir.'/bz.homewear', '--sortie' => $out])->assertSuccessful();

        $csv = File::get($out.'/produits.csv');
        $this->assertStringContainsString('Pyjama satin Rose;pyjamas;femme;satin;450;399;', $csv);
        $this->assertStringContainsString('Peignoir polaire enfant;peignoirs;enfant;polaire;249;;', $csv);
        $this->assertStringContainsString('À renommer – publication du 2026-09-01', $csv);
        $this->assertCount(4, File::files($out.'/photos')); // 2 + 1 + 1, sans la photo de profil

        // Le brouillon s'importe tel quel ; la ligne sans prix est refusée tant qu'on ne l'a pas complétée.
        $this->artisan('shop:import-products', ['fichier' => $out.'/produits.csv'])->assertFailed();
        $rose = Product::where('name', 'Pyjama satin Rose')->firstOrFail();
        $this->assertSame(399.0, (float) $rose->sale_price);
        $this->assertCount(2, $rose->images);
        $this->assertSame('enfant', Product::where('name', 'Peignoir polaire enfant')->firstOrFail()->segment->value);

        // Pas d'écrasement accidentel des corrections
        $this->artisan('shop:from-instagram', ['dossier' => $this->dir.'/bz.homewear', '--sortie' => $out])->assertFailed();
    }

    public function test_it_groups_photo_series_and_imports_them_hidden_with_a_default_price(): void
    {
        // Même article publié en 3 photos séparées, sans légende, puis un autre article 1 heure plus tard
        $this->instaPost('2025-12-16_16-57-08_UTC', [''], null);
        $this->instaPost('2025-12-16_16-57-15_UTC', [''], null);
        $this->instaPost('2025-12-16_16-58-42_UTC', [''], null);
        $this->instaPost('2025-12-16_18-00-00_UTC', [''], null);

        $out = $this->dir.'/catalogue';
        $this->artisan('shop:from-instagram', [
            'dossier' => $this->dir.'/bz.homewear', '--sortie' => $out,
            '--regrouper' => 120, '--prix' => '199', '--masquer' => true,
        ])->expectsOutputToContain('4 publication(s) → 2 produit(s).')->assertSuccessful();

        $this->artisan('shop:import-products', ['fichier' => $out.'/produits.csv'])->assertSuccessful();

        $products = Product::orderBy('id')->get();
        $this->assertCount(2, $products);
        $this->assertSame([1, 3], $products->map(fn ($p) => $p->images()->count())->sort()->values()->all());
        $this->assertTrue($products->every(fn ($p) => ! $p->is_active && (float) $p->price === 199.0));
    }
}
