<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'size' => ['required', 'string', 'max:20'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:'.config('shop.max_quantity_per_item')],
        ];
    }

    public function attributes(): array
    {
        return ['size' => 'taille', 'quantity' => 'quantité', 'product_id' => 'produit'];
    }

    public function messages(): array
    {
        return ['size.required' => 'Veuillez choisir une taille.'];
    }
}
