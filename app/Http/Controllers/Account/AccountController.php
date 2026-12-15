<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();

        return view('account.dashboard', [
            'user' => $user,
            'recentOrders' => $user->orders()->withCount('items')->take(5)->get(),
            'ordersCount' => $user->orders()->count(),
            'totalSpent' => (float) $user->orders()->revenue()->sum('total'),
        ]);
    }
}
