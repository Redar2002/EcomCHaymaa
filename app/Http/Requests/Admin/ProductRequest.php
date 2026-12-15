<?php

namespace App\Http\Requests\Admin;

use App\Enums\Segment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('access-admin') ?? false;
    }

    protected function prepareForValidation(): void
    {
        // Les tailles arrivent sous forme [{size, stock}], on ignore les lignes vides.
        $sizes = collect($this->input('sizes', []))
            ->filter(fn ($row) => is_array($row) && filled($row['size'] ?? null))
            ->map(fn ($row) => ['size' => trim((string) $row['size']), 'stock' => $row['stock'] ?? 0])
            ->values()
            ->all();

        $this->merge([
            'sizes' => $sizes,
            'slug' => filled($this->input('slug')) ? Str::slug($this->input('slug')) : null,
            'sale_price' => filled($this->input('sale_price')) ? str_replace(',', '.', $this->input('sale_price')) : null,
            'price' => str_replace(',', '.', (string) $this->input('price')),
            'is_featured' => $this->boolean('is_featured'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:170', Rule::unique('products', 'slug')->ignore($product?->id)],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'segment' => ['required', Rule::enum(Segment::class)],
            'material' => ['required', Rule::in(array_keys(config('shop.materials')))],
            'description' => ['nullable', 'string', 'max:5000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999'],
            'sale_price' => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
            'sizes' => ['required', 'array', 'min:1', 'max:20'],
            'sizes.*.size' => ['required', 'string', 'max:20', 'distinct'],
            'sizes.*.stock' => ['required', 'integer', 'min:0', 'max:100000'],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $product = $this->route('product');
                $existing = $product ? $product->images()->count() : 0;
                if ($existing + count($this->file('images', [])) > 12) {
                    $validator->errors()->add('images', 'Un produit ne peut pas avoir plus de 12 images.');
                }
            },
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nom',
            'category_id' => 'catégorie',
            'segment' => 'segment',
            'material' => 'matière',
            'price' => 'prix',
            'sale_price' => 'prix promo',
            'sizes' => 'tailles',
            'sizes.*.size' => 'taille',
            'sizes.*.stock' => 'stock',
            'images.*' => 'image',
        ];
    }

    public function messages(): array
    {
        return [
            'sale_price.lt' => 'Le prix promo doit être inférieur au prix normal.',
            'sizes.required' => 'Ajoutez au moins une taille avec son stock.',
            'sizes.*.size.distinct' => 'Chaque taille ne doit apparaître qu\'une fois.',
        ];
    }

    public function productData(): array
    {
        return $this->safe()->only([
            'name', 'slug', 'category_id', 'segment', 'material', 'description',
            'price', 'sale_price', 'is_featured', 'is_active',
        ]);
    }
}
