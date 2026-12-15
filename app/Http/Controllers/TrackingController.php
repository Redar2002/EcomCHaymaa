<?php

namespace App\Http\Controllers;

use App\Http\Requests\TrackOrderRequest;
use App\Models\Order;
use App\Support\Phone;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TrackingController extends Controller
{
    public function index(): View
    {
        return view('tracking.index');
    }

    public function lookup(TrackOrderRequest $request): RedirectResponse
    {
        $order = Order::where('number', $request->validated('number'))->first();

        // Même message d'erreur dans tous les cas, pour ne pas révéler l'existence d'un numéro.
        if (! $order || Phone::normalize($order->phone) !== Phone::normalize($request->validated('phone'))) {
            return back()->withInput()->withErrors([
                'number' => 'Aucune commande ne correspond à ce numéro et à ce téléphone.',
            ]);
        }

        return redirect()->to($order->trackingUrl());
    }

    public function show(Order $order): View
    {
        return view('tracking.show', ['order' => $order->load('items')]);
    }
}
