<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductSize;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $threshold = (int) config('shop.low_stock_threshold');

        return view('admin.dashboard', [
            'stats' => [
                'revenue' => (float) Order::revenue()->sum('total'),
                'orders' => Order::count(),
                'pending' => Order::where('status', OrderStatus::Pending)->count(),
                'customers' => User::where('role', UserRole::Customer)->count(),
                'outOfStock' => Product::active()->whereDoesntHave('sizes', fn ($q) => $q->where('stock', '>', 0))->count(),
            ],
            'salesChart' => $this->salesChart(14),
            'bestSellers' => OrderItem::query()
                ->select('product_id', 'product_name', DB::raw('SUM(quantity) as sold'), DB::raw('SUM(line_total) as revenue'))
                ->whereHas('order', fn ($q) => $q->revenue())
                ->groupBy('product_id', 'product_name')
                ->orderByDesc('sold')
                ->take(5)
                ->get(),
            'latestOrders' => Order::latest()->take(6)->get(),
            'lowStock' => ProductSize::query()
                ->with('product:id,name,slug')
                ->where('stock', '<=', $threshold)
                ->whereHas('product', fn ($q) => $q->active())
                ->orderBy('stock')
                ->take(10)
                ->get(),
            'lowStockThreshold' => $threshold,
        ]);
    }

    /** @return array<int, array{date:Carbon, label:string, total:float, count:int}> */
    private function salesChart(int $days): array
    {
        $from = now()->subDays($days - 1)->startOfDay();

        $rows = Order::revenue()
            ->where('created_at', '>=', $from)
            ->get(['created_at', 'total'])
            ->groupBy(fn (Order $o) => $o->created_at->toDateString());

        return collect(range(0, $days - 1))->map(function ($i) use ($from, $rows) {
            $date = $from->copy()->addDays($i);
            $day = $rows->get($date->toDateString(), collect());

            return [
                'date' => $date,
                'label' => $date->translatedFormat('d M'),
                'total' => (float) $day->sum('total'),
                'count' => $day->count(),
            ];
        })->all();
    }
}
