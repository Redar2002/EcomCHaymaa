<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

/**
 * Création / mise à jour des produits depuis l'administration :
 * données, stock par taille et images.
 */
class ProductManager
{
    /**
     * @param  array<int, array{size:string, stock:int}>  $sizes
     * @param  array<int, UploadedFile>  $images
     */
    public function create(array $data, array $sizes, array $images = []): Product
    {
        $product = DB::transaction(function () use ($data, $sizes) {
            $product = Product::create($data);
            $this->syncSizes($product, $sizes);

            return $product;
        });

        $this->storeImages($product, $images);

        return $product;
    }

    public function update(Product $product, array $data, array $sizes, array $images = []): Product
    {
        DB::transaction(function () use ($product, $data, $sizes) {
            $product->update($data);
            $this->syncSizes($product, $sizes);
        });

        $this->storeImages($product, $images);

        return $product->refresh();
    }

    public function delete(Product $product): void
    {
        DB::transaction(function () use ($product) {
            // Supprime les fichiers via l'événement « deleted » de ProductImage.
            $product->images()->get()->each->delete();
            $product->delete();
        });
    }

    /** @param array<int, array{size:string, stock:int}> $sizes */
    public function syncSizes(Product $product, array $sizes): void
    {
        $keep = [];
        foreach (array_values($sizes) as $position => $row) {
            $size = $product->sizes()->updateOrCreate(
                ['size' => $row['size']],
                ['stock' => (int) $row['stock'], 'position' => $position],
            );
            $keep[] = $size->id;
        }

        $product->sizes()->whereNotIn('id', $keep)->delete();
    }

    /** @param array<int, UploadedFile> $images */
    public function storeImages(Product $product, array $images): void
    {
        $position = (int) $product->images()->max('position');

        foreach ($images as $file) {
            $path = $file->store('products/'.$product->id, 'public');
            $product->images()->create([
                'path' => $path,
                'alt' => $product->name,
                'position' => ++$position,
            ]);
        }
    }
}
