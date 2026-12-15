<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Segment;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\ProductManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly ProductManager $manager) {}

    public function index(Request $request): View
    {
        $products = Product::query()
            ->with(['category', 'mainImage'])
            ->withTotalStock()
            ->search($request->string('q')->toString())
            ->when($request->integer('categorie'), fn ($q, $id) => $q->where('category_id', $id))
            ->when(Segment::tryFrom((string) $request->query('segment')), fn ($q, $s) => $q->where('segment', $s))
            ->when($request->query('statut') === 'actif', fn ($q) => $q->where('is_active', true))
            ->when($request->query('statut') === 'inactif', fn ($q) => $q->where('is_active', false))
            ->when($request->query('statut') === 'rupture', fn ($q) => $q->whereDoesntHave('sizes', fn ($s) => $s->where('stock', '>', 0)))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::ordered()->get(),
            'segments' => Segment::options(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', $this->formData(new Product(['is_active' => true])));
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = $this->manager->create($request->productData(), $request->validated('sizes'), $request->file('images', []));

        return redirect()->route('admin.products.edit', $product)->with('success', 'Produit créé avec succès.');
    }

    public function edit(Product $product): View
    {
        $product->load(['images', 'sizes']);

        return view('admin.products.form', $this->formData($product));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product = $this->manager->update($product, $request->productData(), $request->validated('sizes'), $request->file('images', []));

        return redirect()->route('admin.products.edit', $product)->with('success', 'Produit mis à jour.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->manager->delete($product);

        return redirect()->route('admin.products.index')->with('success', 'Produit supprimé.');
    }

    public function destroyImage(Product $product, ProductImage $image): RedirectResponse
    {
        $image->delete();

        return back()->with('success', 'Image supprimée.');
    }

    private function formData(Product $product): array
    {
        return [
            'product' => $product,
            'categories' => Category::ordered()->get(),
            'segments' => Segment::options(),
            'materials' => config('shop.materials'),
            'sizePresets' => config('shop.sizes'),
        ];
    }
}
