<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Support\PlaceholderImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    /**
     * [nom, catégorie, segment, matière, prix, prix promo, vedette, jours depuis création, tailles]
     * Tailles : 'adult' | 'kids' | 'shoes' | 'unique'
     */
    private const PRODUCTS = [
        // Femme
        ['Pyjama satin Rose Poudré', 'pyjamas', 'femme', 'satin', 449, 379, true, 3, 'adult'],
        ['Pyjama coton Fleurs de Lin', 'pyjamas', 'femme', 'coton', 329, null, true, 12, 'adult'],
        ['Pyjama velours Nuit Étoilée', 'pyjamas', 'femme', 'velours', 499, null, false, 45, 'adult'],
        ['Ensemble lounge Terracotta', 'ensembles-interieur', 'femme', 'viscose', 459, 399, true, 5, 'adult'],
        ['Ensemble côtelé Sable', 'ensembles-interieur', 'femme', 'coton', 389, null, false, 60, 'adult'],
        ['Chemise de nuit Dentelle Ivoire', 'chemises-robes-de-nuit', 'femme', 'satin', 299, 249, true, 8, 'adult'],
        ['Robe de nuit Viscose Fleurie', 'chemises-robes-de-nuit', 'femme', 'viscose', 279, null, false, 20, 'adult'],
        ['Nuisette satin Champagne', 'chemises-robes-de-nuit', 'femme', 'satin', 249, null, false, 90, 'adult'],
        ['Peignoir polaire Nuage', 'peignoirs', 'femme', 'polaire', 399, 339, true, 15, 'adult'],
        ['Kimono satin Pivoine', 'peignoirs', 'femme', 'satin', 359, null, false, 40, 'adult'],
        ['Chaussons pompons Rose', 'chaussons-chaussettes', 'femme', 'polaire', 149, null, true, 2, 'shoes'],
        ['Chaussettes cocooning (lot de 3)', 'chaussons-chaussettes', 'femme', 'polaire', 99, 79, false, 25, 'unique'],
        ['Masque de nuit satin', 'accessoires-cosy', 'femme', 'satin', 89, null, false, 10, 'unique'],
        ['Chouchous satin (lot de 4)', 'accessoires-cosy', 'femme', 'satin', 69, null, false, 70, 'unique'],
        // Homme
        ['Pyjama coton Rayures Marine', 'pyjamas', 'homme', 'coton', 349, null, true, 6, 'adult'],
        ['Pyjama flanelle Écossais', 'pyjamas', 'homme', 'coton', 389, 329, false, 35, 'adult'],
        ['Ensemble jogging maison Anthracite', 'ensembles-interieur', 'homme', 'coton', 429, null, true, 18, 'adult'],
        ['Ensemble polaire Grand Froid', 'ensembles-interieur', 'homme', 'polaire', 479, 419, false, 50, 'adult'],
        ['Peignoir éponge Gentleman', 'peignoirs', 'homme', 'coton', 449, null, false, 28, 'adult'],
        ['Robe de chambre velours Bordeaux', 'peignoirs', 'homme', 'velours', 549, 469, true, 4, 'adult'],
        ['Chaussons mules Feutre', 'chaussons-chaussettes', 'homme', 'polaire', 179, null, false, 75, 'shoes'],
        ['Chaussettes laine douce', 'chaussons-chaussettes', 'homme', 'coton', 69, null, false, 100, 'unique'],
        // Enfant
        ['Pyjama Petit Ourson', 'pyjamas', 'enfant', 'coton', 199, null, true, 7, 'kids'],
        ['Pyjama Licorne Pastel', 'pyjamas', 'enfant', 'velours', 229, 189, true, 9, 'kids'],
        ['Pyjama Dinosaures', 'pyjamas', 'enfant', 'coton', 199, null, false, 33, 'kids'],
        ['Ensemble lounge Mini Câlin', 'ensembles-interieur', 'enfant', 'polaire', 249, null, false, 22, 'kids'],
        ['Chemise de nuit Petite Fleur', 'chemises-robes-de-nuit', 'enfant', 'coton', 169, null, false, 55, 'kids'],
        ['Peignoir à capuche Lapin', 'peignoirs', 'enfant', 'polaire', 259, 219, true, 11, 'kids'],
        ['Chaussons Petit Renard', 'chaussons-chaussettes', 'enfant', 'polaire', 129, null, false, 14, 'unique'],
        ['Doudou bouillotte Nuage', 'accessoires-cosy', 'enfant', 'polaire', 149, null, false, 1, 'unique'],
    ];

    private const DESCRIPTIONS = [
        'satin' => 'Un satin fluide et lumineux qui glisse sur la peau. Coupe ample et finitions soignées pour un confort chic, nuit après nuit.',
        'coton' => 'Coton doux et respirant, idéal au quotidien. Facile d\'entretien, il garde sa douceur lavage après lavage.',
        'velours' => 'Velours moelleux et enveloppant pour les soirées fraîches. Une douceur cocooning incomparable.',
        'viscose' => 'Viscose légère et fluide, agréable même par temps chaud. Tombé élégant et toucher soyeux.',
        'polaire' => 'Polaire ultra-douce et chaude pour un effet « nuage ». Parfaite pour l\'hiver à la maison.',
    ];

    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');
        $shapes = collect(CategorySeeder::CATEGORIES)->map(fn ($c) => $c[2]);
        $sizes = config('shop.sizes');

        foreach (self::PRODUCTS as $i => [$name, $cat, $segment, $material, $price, $sale, $featured, $age, $sizeSet]) {
            $product = Product::updateOrCreate(['name' => $name], [
                'category_id' => $categories[$cat],
                'segment' => $segment,
                'material' => $material,
                'price' => $price,
                'sale_price' => $sale,
                'is_featured' => $featured,
                'is_active' => true,
                'description' => self::DESCRIPTIONS[$material]."\n\nEntretien : lavage en machine à 30 °C, ne pas sécher en tambour.",
            ]);
            $product->forceFill(['created_at' => now()->subDays($age)])->save();

            // Stock par taille (déterministe) : quelques ruptures et stocks faibles pour la démo.
            $product->sizes()->delete();
            foreach ($sizes[$sizeSet] as $pos => $size) {
                $stock = ($i * 7 + $pos * 5) % 23;
                if ($i % 9 === 0 && $pos === 0) {
                    $stock = 0;
                }
                $product->sizes()->create(['size' => $size, 'stock' => $stock, 'position' => $pos]);
            }

            // 2 ou 3 visuels SVG par produit.
            $product->images()->get()->each->delete();
            $count = 2 + ($i % 2);
            for ($v = 0; $v < $count; $v++) {
                $path = "products/{$product->id}/visuel-".($v + 1).'.svg';
                Storage::disk('public')->put($path, PlaceholderImage::make($name, $shapes[$cat], $i + $v * 3));
                $product->images()->create(['path' => $path, 'alt' => $name, 'position' => $v]);
            }
        }
    }
}
