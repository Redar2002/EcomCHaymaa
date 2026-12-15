<?php

namespace App\Models;

use App\Enums\Segment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    /**
     * Expression SQL du prix effectif (promo si présente).
     * Le CAST en DECIMAL donne une affinité numérique à l'expression, ce qui rend
     * les comparaisons avec des valeurs liées fiables sous SQLite comme sous MySQL.
     */
    public const EFFECTIVE_PRICE_SQL = 'CAST(COALESCE(products.sale_price, products.price) AS DECIMAL(10,2))';

    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 'segment', 'material',
        'price', 'sale_price', 'is_featured', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'segment' => Segment::class,
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Product $product) {
            if (blank($product->slug)) {
                $product->slug = static::uniqueSlug($product->name, $product->id);
            }
        });
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'produit';
        $slug = $base;
        $i = 2;
        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /* ----------------------------------------------------------------- Relations */

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('position')->orderBy('id');
    }

    public function mainImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->ofMany(['position' => 'min', 'id' => 'min']);
    }

    public function sizes(): HasMany
    {
        return $this->hasMany(ProductSize::class)->orderBy('position')->orderBy('id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /* -------------------------------------------------------------------- Scopes */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('products.is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('products.is_featured', true);
    }

    public function scopeOnSale(Builder $query): Builder
    {
        return $query->whereNotNull('products.sale_price')->whereColumn('products.sale_price', '<', 'products.price');
    }

    public function scopeWithTotalStock(Builder $query): Builder
    {
        return $query->withSum('sizes as total_stock', 'stock');
    }

    public function scopePriceBetween(Builder $query, int|float|string|null $min, int|float|string|null $max): Builder
    {
        if (is_numeric($min)) {
            $query->whereRaw(self::EFFECTIVE_PRICE_SQL.' >= ?', [(float) $min]);
        }
        if (is_numeric($max)) {
            $query->whereRaw(self::EFFECTIVE_PRICE_SQL.' <= ?', [(float) $max]);
        }

        return $query;
    }

    public function scopeOrderByEffectivePrice(Builder $query, string $direction = 'asc'): Builder
    {
        return $query->orderByRaw(self::EFFECTIVE_PRICE_SQL.' '.($direction === 'desc' ? 'desc' : 'asc'));
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }
        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';

        return $query->where('products.name', 'like', $like);
    }

    /* ------------------------------------------------------------ Helpers métier */

    public function isOnSale(): bool
    {
        return $this->sale_price !== null && (float) $this->sale_price < (float) $this->price;
    }

    /** Prix réellement facturé. */
    public function currentPrice(): float
    {
        return $this->isOnSale() ? (float) $this->sale_price : (float) $this->price;
    }

    public function discountPercent(): ?int
    {
        if (! $this->isOnSale() || (float) $this->price <= 0) {
            return null;
        }

        return (int) round(100 - ((float) $this->sale_price / (float) $this->price * 100));
    }

    public function isNew(): bool
    {
        return $this->created_at !== null
            && $this->created_at->gt(now()->subDays(config('shop.new_product_days')));
    }

    public function totalStock(): int
    {
        if (array_key_exists('total_stock', $this->attributes)) {
            return (int) $this->attributes['total_stock'];
        }

        return (int) ($this->relationLoaded('sizes') ? $this->sizes->sum('stock') : $this->sizes()->sum('stock'));
    }

    public function inStock(): bool
    {
        return $this->totalStock() > 0;
    }

    public function stockFor(string $size): int
    {
        $sizes = $this->relationLoaded('sizes') ? $this->sizes : $this->sizes()->get();

        return (int) optional($sizes->firstWhere('size', $size))->stock;
    }

    public function materialLabel(): string
    {
        return config('shop.materials.'.$this->material, Str::ucfirst((string) $this->material));
    }

    public function imageUrl(): ?string
    {
        $image = $this->relationLoaded('images') ? $this->images->first() : $this->mainImage;

        return $image?->url();
    }

    /** Produits de la même catégorie ou du même segment. */
    public function related(int $limit = 4)
    {
        return static::query()
            ->active()
            ->whereKeyNot($this->id)
            ->where(fn ($q) => $q->where('category_id', $this->category_id)->orWhere('segment', $this->segment))
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$this->category_id])
            ->with(['mainImage', 'images', 'sizes', 'category'])
            ->withTotalStock()
            ->latest()
            ->limit($limit)
            ->get();
    }

    /** Liste des matières utilisées (pour les filtres). */
    public static function availableMaterials(): array
    {
        $used = static::active()->distinct()->pluck('material')->all();

        return collect(config('shop.materials'))->only($used)->all();
    }

    /** Tailles utilisées par des produits actifs, ordonnées comme dans la config. */
    public static function availableSizes(): array
    {
        $used = DB::table('product_sizes')
            ->join('products', 'products.id', '=', 'product_sizes.product_id')
            ->where('products.is_active', true)
            ->distinct()
            ->pluck('product_sizes.size')
            ->all();

        $ordered = collect(config('shop.sizes'))->flatten()->all();

        return collect($ordered)->filter(fn ($s) => in_array($s, $used, true))
            ->merge(array_diff($used, $ordered))
            ->values()
            ->all();
    }
}
