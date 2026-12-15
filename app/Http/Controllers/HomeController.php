<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $base = fn () => Product::active()->with(['mainImage', 'images', 'sizes', 'category'])->withTotalStock();

        return view('home', [
            'featuredCategories' => Category::featured()->ordered()->withCount(['products' => fn ($q) => $q->active()])->take(6)->get(),
            'popularProducts' => $base()->featured()->latest()->take(8)->get(),
            'newProducts' => $base()->latest()->take(8)->get(),
            'saleProduct' => $base()->onSale()->inRandomOrder()->first(),
        ]);
    }
}
