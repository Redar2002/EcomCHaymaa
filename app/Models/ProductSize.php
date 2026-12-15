<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductSize extends Model
{
    use HasFactory;

    protected $fillable = ['size', 'stock', 'position'];

    protected function casts(): array
    {
        return [
            'stock' => 'integer',
            'position' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function inStock(): bool
    {
        return $this->stock > 0;
    }

    public function isLow(): bool
    {
        return $this->stock > 0 && $this->stock <= config('shop.low_stock_threshold');
    }
}
