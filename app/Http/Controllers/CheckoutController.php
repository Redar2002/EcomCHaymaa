<?php

namespace App\Http\Controllers;

use App\Exceptions\CartException;
use App\Exceptions\InsufficientStockException;
use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Services\Cart\CartService;
use App\Services\OrderNotifier;
use App\Services\OrderService;
use App\Services\Payment\PaymentManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
        private readonly OrderService $orders,
        private readonly OrderNotifier $notifier,
    ) {}

    public function create(Request $request, PaymentManager $payments): View|RedirectResponse
    {
        $summary = $this->cart->summary();
        if ($summary->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        return view('checkout.create', [
            'summary' => $summary,
            'user' => $request->user(),
            'cities' => config('shop.cities'),
            'paymentMethods' => $payments->availableMethods(),
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $lines = $this->cart->lines();

        try {
            $order = $this->orders->place($lines, $request->customer(), $request->paymentMethod(), $request->user());
        } catch (InsufficientStockException|CartException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        // À partir d'ici, la commande est enregistrée (transaction validée).
        $this->cart->clear();
        $payment = $this->orders->processPayment($order);

        // Les e-mails ne sont jamais bloquants : les erreurs sont capturées et journalisées.
        $this->notifier->sendConfirmation($order);
        $this->notifier->notifyAdmin($order);

        // Mémorise la commande dans la session pour afficher la page de confirmation sans compte.
        $request->session()->push('placed_orders', $order->number);

        if ($payment->requiresRedirect()) {
            return redirect()->away($payment->redirectUrl);
        }

        return redirect()->route('checkout.success', $order);
    }

    public function success(Request $request, Order $order): View
    {
        $allowed = in_array($order->number, $request->session()->get('placed_orders', []), true)
            || ($request->user() && $order->user_id === $request->user()->id);

        abort_unless($allowed, 404);

        return view('checkout.success', ['order' => $order->load('items')]);
    }
}
