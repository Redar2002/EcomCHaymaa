<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Support\PlaceholderImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CategorySeeder extends Seeder
{
    /** slug => [nom, description, forme, vedette] */
    public const CATEGORIES = [
        'pyjamas' => ['Pyjamas', 'Des pyjamas doux pour des nuits paisibles.', 'pyjama', true],
        'ensembles-interieur' => ['Ensembles d\'intérieur / loungewear', 'Confortables et élégants pour toute la journée à la maison.', 'lounge', true],
        'chemises-robes-de-nuit' => ['Chemises & robes de nuit', 'Légèreté et féminité pour dormir en beauté.', 'nightdress', true],
        'peignoirs' => ['Peignoirs & robes de chambre', 'Enveloppants et chaleureux, parfaits après la douche.', 'robe', true],
        'chaussons-chaussettes' => ['Chaussons & chaussettes', 'Des pieds bien au chaud, toute l\'année.', 'slippers', true],
        'accessoires-cosy' => ['Accessoires cosy', 'Masques de nuit, chouchous et petites douceurs.', 'accessory', true],
    ];

    public function run(): void
    {
        $position = 0;
        foreach (self::CATEGORIES as $slug => [$name, $description, $shape, $featured]) {
            $path = "categories/{$slug}.svg";
            Storage::disk('public')->put($path, PlaceholderImage::make($name, $shape, $position, 800, 800));

            Category::updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'description' => $description,
                'image_path' => $path,
                'position' => $position++,
                'is_featured' => $featured,
            ]);
        }
    }
}
