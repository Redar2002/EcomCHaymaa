<?php

namespace App\Services;

use App\Enums\Segment;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Filtres, recherche et tris du catalogue public.
 * Les valeurs invalides sont ignorées silencieusement (URL partageables robustes).
 */
class CatalogFilter
{
    public const SORTS = [
        'nouveautes' => 'Nouveautés',
        'prix-asc' => 'Prix croissant',
        'prix-desc' => 'Prix décroissant',
        'nom' => 'Nom (A → Z)',
    ];

    /** @var array<string, mixed> */
    public readonly array $filters;

    public function __construct(Request $request)
    {
        $segment = Segment::tryFrom((string) $request->query('segment'));
        $category = is_string($request->query('categorie')) ? $request->query('categorie') : null;
        $material = (string) $request->query('matiere');
        $size = is_string($request->query('taille')) ? $request->query('taille') : null;
        $min = $request->query('prix_min');
        $max = $request->query('prix_max');
        $sort = (string) $request->query('tri');

        $this->filters = [
            'q' => mb_substr(trim((string) (is_string($request->query('q')) ? $request->query('q') : '')), 0, 100),
            'segment' => $segment?->value,
            'categorie' => $category,
            'matiere' => array_key_exists($material, config('shop.materials')) ? $material : null,
            'taille' => $size !== null && $size !== '' ? mb_substr($size, 0, 20) : null,
            'prix_min' => is_numeric($min) && $min >= 0 ? (float) $min : null,
            'prix_max' => is_numeric($max) && $max > 0 ? (float) $max : null,
            'promo' => $request->boolean('promo'),
            'tri' => array_key_exists($sort, self::SORTS) ? $sort : 'nouveautes',
        ];
    }

    public function apply(Builder $query): Builder
    {
        $f = $this->filters;

        $query->active()
            ->search($f['q'])
            ->when($f['segment'], fn ($q, $v) => $q->where('products.segment', $v))
            ->when($f['categorie'], fn ($q, $slug) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->when($f['matiere'], fn ($q, $v) => $q->where('products.material', $v))
            ->when($f['taille'], fn ($q, $v) => $q->whereHas('sizes', fn ($s) => $s->where('size', $v)->where('stock', '>', 0)))
            ->when($f['promo'], fn ($q) => $q->onSale())
            ->priceBetween($f['prix_min'], $f['prix_max']);

        return match ($f['tri']) {
            'prix-asc' => $query->orderByEffectivePrice('asc')->orderBy('products.id'),
            'prix-desc' => $query->orderByEffectivePrice('desc')->orderBy('products.id'),
            'nom' => $query->orderBy('products.name'),
            default => $query->latest('products.created_at')->orderByDesc('products.id'),
        };
    }

    /**
     * Filtres actifs, chacun avec l'URL permettant de le retirer.
     *
     * @return array<int, array{label:string, url:string}>
     */
    public function activeFilters(): array
    {
        $f = $this->filters;
        $labels = [];

        if ($f['q'] !== '') {
            $labels['q'] = '« '.$f['q'].' »';
        }
        if ($f['segment']) {
            $labels['segment'] = Segment::from($f['segment'])->label();
        }
        if ($f['categorie']) {
            $labels['categorie'] = Category::where('slug', $f['categorie'])->value('name') ?? $f['categorie'];
        }
        if ($f['matiere']) {
            $labels['matiere'] = config('shop.materials.'.$f['matiere']);
        }
        if ($f['taille']) {
            $labels['taille'] = 'Taille '.$f['taille'];
        }
        if ($f['prix_min'] !== null) {
            $labels['prix_min'] = 'Dès '.format_mad($f['prix_min']);
        }
        if ($f['prix_max'] !== null) {
            $labels['prix_max'] = 'Jusqu\'à '.format_mad($f['prix_max']);
        }
        if ($f['promo']) {
            $labels['promo'] = 'En promotion';
        }

        $current = $this->query();

        return collect($labels)->map(fn ($label, $key) => [
            'label' => $label,
            'url' => route('shop.index', collect($current)->except([$key, 'page'])->all()),
        ])->values()->all();
    }

    /** Paramètres non vides (pour la pagination et les liens). */
    public function query(): array
    {
        return collect($this->filters)
            ->reject(fn ($v, $k) => $v === null || $v === '' || $v === false || ($k === 'tri' && $v === 'nouveautes'))
            ->map(fn ($v) => $v === true ? 1 : $v)
            ->all();
    }
}
