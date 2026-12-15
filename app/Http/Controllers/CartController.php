<?php

namespace App\Http\Controllers;

use App\Exceptions\CartException;
use App\Http\Requests\AddToCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Models\Product;
use App\Services\Cart\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function index(): View
    {
        return view('cart.index', ['summary' => $this->cart->summary()]);
    }

    public function store(AddToCartRequest $request): JsonResponse|RedirectResponse
    {
        $product = Product::findOrFail($request->integer('product_id'));

        try {
            $this->cart->add($product, $request->string('size')->toString(), $request->integer('quantity', 1) ?: 1);
        } catch (CartException $e) {
            return $this->respond($request, false, $e->getMessage(), 422);
        }

        return $this->respond($request, true, "« {$product->name} » a été ajouté à votre panier.");
    }

    public function update(UpdateCartRequest $request, string $key): JsonResponse|RedirectResponse
    {
        try {
            $this->cart->update($key, $request->integer('quantity'));
        } catch (CartException $e) {
            return $this->respond($request, false, $e->getMessage(), 422);
        }

        return $this->respond($request, true, 'Panier mis à jour.');
    }

    public function destroy(Request $request, string $key): JsonResponse|RedirectResponse
    {
        $this->cart->remove($key);

        return $this->respond($request, true, 'Article retiré du panier.');
    }

    public function clear(Request $request): JsonResponse|RedirectResponse
    {
        $this->cart->clear();

        return $this->respond($request, true, 'Votre panier a été vidé.');
    }

    private function respond(Request $request, bool $ok, string $message, int $status = 200): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'ok' => $ok,
                'message' => $message,
                'cart' => $this->cart->summary()->toArray(),
            ], $status);
        }

        return back()->with($ok ? 'success' : 'error', $message);
    }
}
