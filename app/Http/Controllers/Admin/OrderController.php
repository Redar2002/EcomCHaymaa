<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Exceptions\InvalidOrderStatusTransition;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderNotifier;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orders,
        private readonly OrderNotifier $notifier,
    ) {}

    public function index(Request $request): View
    {
        $status = OrderStatus::tryFrom((string) $request->query('statut'));
        $from = $this->date($request->query('du'));
        $to = $this->date($request->query('au'));
        $q = trim((string) $request->query('q'));
        $digits = preg_replace('/\D/', '', $q);

        $orders = Order::query()
            ->withSum('items as items_quantity', 'quantity')
            ->when($status, fn ($query, $s) => $query->where('status', $s))
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('number', 'like', "%{$q}%")
                ->orWhere('customer_name', 'like', "%{$q}%")
                ->when(strlen($digits) >= 3, fn ($p) => $p->orWhere('phone', 'like', "%{$digits}%"))
                ->orWhere('email', 'like', "%{$q}%")))
            ->when($from, fn ($query, $d) => $query->where('created_at', '>=', $d->startOfDay()))
            ->when($to, fn ($query, $d) => $query->where('created_at', '<=', $d->endOfDay()))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'statuses' => OrderStatus::cases(),
            'counts' => Order::query()->selectRaw('status, COUNT(*) as aggregate')->groupBy('status')->pluck('aggregate', 'status'),
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order->load(['items.product.mainImage', 'user'])]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        try {
            $order = $this->orders->changeStatus($order, $request->status());
        } catch (InvalidOrderStatusTransition $e) {
            return back()->with('error', $e->getMessage());
        }

        $message = "Statut mis à jour : {$order->status->label()}.";
        if ($order->status === OrderStatus::Cancelled) {
            $message .= ' Le stock a été réintégré.';
        }

        if ($request->boolean('notify_customer')) {
            $message .= $this->notifier->notifyStatusChange($order)
                ? ' Le client a été prévenu par e-mail.'
                : ' L\'e-mail au client n\'a pas pu être envoyé (voir les logs).';
        }

        return back()->with('success', $message);
    }

    public function resendConfirmation(Order $order): RedirectResponse
    {
        return $this->notifier->resendConfirmation($order)
            ? back()->with('success', 'E-mail de confirmation renvoyé à '.$order->email.'.')
            : back()->with('error', 'Échec de l\'envoi de l\'e-mail. Une relance automatique est prévue.');
    }

    private function date(mixed $value): ?Carbon
    {
        if (! is_string($value) || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return null;
        }

        return rescue(fn () => Carbon::createFromFormat('Y-m-d', $value), null, false);
    }
}
