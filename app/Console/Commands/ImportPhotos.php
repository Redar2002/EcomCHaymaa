<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Importe des photos rangées par catégorie et les associe aux produits.
 *
 *   storage/app/photos/
 *   ├── pyjamas/                 ← un dossier par slug de catégorie
 *   │   ├── 01.jpg
 *   │   └── 02.jpg
 *   ├── peignoirs/
 *   └── …
 *
 * Chaque produit de la catégorie reçoit --per-product photos, réparties en tournant sur celles du
 * dossier ; la première photo devient aussi le visuel de la catégorie. Avec --replace, les visuels
 * générés (placeholders SVG) sont supprimés. Les photos téléversées depuis l'administration ne sont
 * jamais supprimées.
 */
class ImportPhotos extends Command
{
    protected $signature = 'shop:import-photos
        {dir? : Dossier source (défaut : storage/app/photos)}
        {--per-product=2 : Nombre de photos par produit}
        {--replace : Supprimer les visuels générés (SVG) avant import}';

    protected $description = 'Importe des photos par catégorie (un dossier par slug) et les associe aux produits';

    private const EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public function handle(): int
    {
        $dir = $this->argument('dir') ?: storage_path('app/photos');
        if (! File::isDirectory($dir)) {
            $this->error("Dossier introuvable : {$dir}");

            return self::FAILURE;
        }

        $perProduct = max(1, (int) $this->option('per-product'));
        $disk = Storage::disk('public');
        $total = 0;

        foreach (Category::with('products.images')->get() as $category) {
            $folder = $dir.DIRECTORY_SEPARATOR.$category->slug;
            $photos = collect(File::isDirectory($folder) ? File::files($folder) : [])
                ->filter(fn ($f) => in_array(strtolower($f->getExtension()), self::EXTENSIONS, true))
                ->sortBy(fn ($f) => $f->getFilename())
                ->values();

            if ($photos->isEmpty()) {
                $this->line("· {$category->name} : aucune photo ({$category->slug}/)");

                continue;
            }

            // Visuel de la catégorie
            $category->update(['image_path' => $this->store($disk, $photos[0], "categories/{$category->slug}")]);

            foreach ($category->products->values() as $i => $product) {
                if ($this->option('replace')) {
                    $product->images
                        ->filter(fn (ProductImage $img) => Str::endsWith(strtolower($img->path), '.svg'))
                        ->each->delete();
                }

                $position = (int) $product->images()->max('position');
                for ($k = 0; $k < min($perProduct, $photos->count()); $k++) {
                    $file = $photos[($i * $perProduct + $k) % $photos->count()];
                    $product->images()->create([
                        'path' => $this->store($disk, $file, "products/{$product->slug}-photo-".($k + 1)),
                        'alt' => $product->name,
                        'position' => ++$position,
                    ]);
                    $total++;
                }
            }

            $this->info("✓ {$category->name} : {$photos->count()} photo(s) pour {$category->products->count()} produit(s)");
        }

        $this->newLine();
        $this->info("{$total} visuel(s) produit importé(s).");

        return self::SUCCESS;
    }

    private function store($disk, \SplFileInfo $file, string $name): string
    {
        $path = $name.'.'.strtolower($file->getExtension());
        $disk->put($path, File::get($file->getPathname()));

        return $path;
    }
}
