<?php

namespace App\Services;

use App\Enums\Segment;
use App\Models\Product;
use App\Models\ProductImage;
use App\Support\PlaceholderImage;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Sélection des pièces du hero « vêtements flottants » de la page d'accueil.
 *
 * Une pièce par univers (pyjama femme, ensemble homme, nuisette satin, peignoir, pyjama enfant, chaussons),
 * choisie parmi les produits actifs et en stock. Les visuels viennent de la base : un visuel généré
 * (placeholder SVG) est détouré à la volée ; une vraie photo est utilisée telle quelle — idéalement un
 * PNG/WebP détouré sur fond transparent, à téléverser depuis l'administration.
 */
class HeroShowcase
{
    /** [segment, slug de catégorie, matière préférée] — l'ordre est celui du carrousel. */
    private const LOOKS = [
        [Segment::Women, 'pyjamas', 'satin'],
        [Segment::Men, 'ensembles-interieur', null],
        [Segment::Women, 'chemises-robes-de-nuit', 'satin'],
        [null, 'peignoirs', null],
        [Segment::Kids, 'pyjamas', null],
        [null, 'chaussons-chaussettes', 'polaire'],
    ];

    public function items(int $max = 6): array
    {
        $products = Product::active()
            ->with(['images', 'sizes', 'category'])
            ->withTotalStock()
            ->get()
            ->filter(fn (Product $p) => $p->totalStock() > 0 && $p->images->isNotEmpty());

        $picked = collect();
        foreach (self::LOOKS as [$segment, $category, $material]) {
            $candidates = $products->filter(fn (Product $p) => $p->category?->slug === $category
                && (! $segment || $p->segment === $segment)
                && ! $picked->contains('id', $p->id));
            $choice = $candidates->first(fn (Product $p) => $material && $p->material === $material)
                ?? $candidates->sortByDesc('is_featured')->first();
            if ($choice) {
                $picked->push($choice);
            }
        }

        // Complète si le catalogue ne couvre pas tous les univers.
        $picked = $picked->concat($products->whereNotIn('id', $picked->pluck('id'))->sortByDesc('is_featured'))->take($max);

        return $picked->values()->map(fn (Product $p, int $i) => $this->present($p, $i))->all();
    }

    private function present(Product $product, int $index): array
    {
        $onSale = $product->isOnSale();

        return [
            'id' => $product->id,
            'index' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
            'name' => $product->name,
            'category' => $product->category?->name,
            'segment' => $product->segment->label(),
            'material' => $product->materialLabel(),
            'excerpt' => Str::limit(Str::before((string) $product->description, "\n"), 150),
            'price' => format_mad($product->currentPrice()),
            'oldPrice' => $onSale ? format_mad((float) $product->price) : null,
            'discount' => $onSale ? $product->discountPercent() : null,
            'stock' => $product->totalStock(),
            'sizes' => $product->sizes->map(fn ($s) => ['size' => $s->size, 'stock' => $s->stock])->values()->all(),
            'images' => $images = $product->images->map(fn (ProductImage $img) => $this->cutout($img))->values()->all(),
            // Vraie photo (non détourée) : présentée comme une carte photo plutôt qu'en silhouette flottante.
            'photo' => ! str_starts_with($images[0] ?? '', 'data:'),
            'url' => route('products.show', $product),
        ];
    }

    /** Visuel détouré (data URI) pour un placeholder SVG, sinon l'URL publique de la photo. */
    private function cutout(ProductImage $image): string
    {
        if (Str::endsWith(strtolower($image->path), '.svg') && Storage::disk('public')->exists($image->path)) {
            $isolated = PlaceholderImage::isolate(Storage::disk('public')->get($image->path));
            if ($isolated) {
                return 'data:image/svg+xml;base64,'.base64_encode($isolated);
            }
        }

        return $image->url();
    }
}
