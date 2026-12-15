<?php

namespace App\Http\Controllers;

use App\Enums\Segment;
use App\Models\Category;
use App\Models\Product;
use App\Services\CatalogFilter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $filter = new CatalogFilter($request);

        $products = $filter->apply(Product::query())
            ->with(['mainImage', 'images', 'sizes', 'category'])
            ->withTotalStock()
            ->paginate(config('shop.per_page'))
            ->appends($filter->query());

        return view('shop.index', [
            'products' => $products,
            'filters' => $filter->filters,
            'activeFilters' => $filter->activeFilters(),
            'sorts' => CatalogFilter::SORTS,
            'segments' => Segment::options(),
            'categories' => Category::ordered()->get(),
            'materials' => Product::availableMaterials(),
            'sizes' => Product::availableSizes(),
            'query' => $filter->query(),
        ]);
    }
}
