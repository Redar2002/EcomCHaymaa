@php
    $max = max(1, collect($salesChart)->max('total'));
    $chartTotal = collect($salesChart)->sum('total');
@endphp
<x-admin-layout title="Tableau de bord">
    <x-admin.page-header title="Tableau de bord" :subtitle="'Bonjour '.auth()->user()->name.', voici l\'activité de la boutique.'" />

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat-card label="Chiffre d'affaires" :value="format_mad($stats['revenue'])" icon="cash" hint="Hors commandes annulées" />
        <x-admin.stat-card label="Commandes" :value="$stats['orders']" icon="clipboard" tone="blue" :hint="$stats['pending'].' en attente'" />
        <x-admin.stat-card label="Clients inscrits" :value="$stats['customers']" icon="users" tone="rose" />
        <x-admin.stat-card label="Produits en rupture" :value="$stats['outOfStock']" icon="alert" :tone="$stats['outOfStock'] ? 'red' : 'green'" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <x-admin.card title="Ventes des 14 derniers jours" class="xl:col-span-2">
            <x-slot:actions><span class="text-sm font-semibold text-primary-600">{{ format_mad($chartTotal) }}</span></x-slot:actions>
            <div class="flex h-56 items-end gap-1.5 sm:gap-2" role="img" aria-label="Graphique des ventes sur 14 jours">
                @foreach ($salesChart as $day)
                    <div class="group relative flex h-full flex-1 flex-col justify-end">
                        <div class="pointer-events-none absolute -top-2 left-1/2 z-10 hidden -translate-x-1/2 -translate-y-full whitespace-nowrap rounded-xl bg-sand-900 px-3 py-1.5 text-xs text-white group-hover:block">
                            {{ $day['label'] }} : {{ format_mad($day['total']) }} ({{ $day['count'] }} cmd)
                        </div>
                        <div class="w-full rounded-t-lg bg-brand-gradient transition-all group-hover:brightness-110" style="height: {{ max(2, round($day['total'] / $max * 100)) }}%; {{ $day['total'] == 0 ? 'opacity:.25' : '' }}"></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex gap-1.5 text-[10px] text-sand-500 sm:gap-2 sm:text-xs">
                @foreach ($salesChart as $day)
                    <span class="flex-1 text-center {{ $loop->index % 2 ? 'hidden sm:block' : '' }}">{{ $day['date']->format('d/m') }}</span>
                @endforeach
            </div>
        </x-admin.card>

        <x-admin.card title="Meilleures ventes" :padding="false">
            <ul class="divide-y divide-sand-200">
                @forelse ($bestSellers as $item)
                    <li class="flex items-center justify-between gap-3 px-6 py-3 text-sm">
                        <div class="min-w-0">
                            <p class="truncate font-medium">{{ $item->product_name }}</p>
                            <p class="text-xs text-sand-500">{{ format_mad($item->revenue) }}</p>
                        </div>
                        <x-badge color="orange">{{ $item->sold }} vendus</x-badge>
                    </li>
                @empty
                    <li class="px-6 py-8 text-center text-sm text-sand-500">Aucune vente pour le moment.</li>
                @endforelse
            </ul>
        </x-admin.card>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <x-admin.card title="Dernières commandes" :padding="false" class="xl:col-span-2">
            <x-slot:actions><a href="{{ route('admin.orders.index') }}" class="link text-sm">Tout voir</a></x-slot:actions>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <tbody class="divide-y divide-sand-200">
                        @forelse ($latestOrders as $order)
                            <tr class="hover:bg-sand-50">
                                <td class="px-6 py-3"><a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-primary-600 hover:underline">{{ $order->number }}</a></td>
                                <td class="px-6 py-3">{{ $order->customer_name }}<br><span class="text-xs text-sand-500">{{ $order->city }}</span></td>
                                <td class="px-6 py-3"><x-badge :color="$order->status->color()">{{ $order->status->label() }}</x-badge></td>
                                <td class="px-6 py-3 text-right font-medium">{{ format_mad($order->total) }}</td>
                            </tr>
                        @empty
                            <x-admin.empty>Aucune commande.</x-admin.empty>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>

        <x-admin.card :title="'Stocks faibles (≤ '.$lowStockThreshold.')'" :padding="false">
            <ul class="divide-y divide-sand-200">
                @forelse ($lowStock as $row)
                    <li class="flex items-center justify-between gap-3 px-6 py-3 text-sm">
                        <a href="{{ route('admin.products.edit', $row->product) }}" class="min-w-0 hover:text-primary-600">
                            <p class="truncate font-medium">{{ $row->product->name }}</p>
                            <p class="text-xs text-sand-500">Taille {{ $row->size }}</p>
                        </a>
                        <x-badge :color="$row->stock === 0 ? 'red' : 'amber'">{{ $row->stock === 0 ? 'Rupture' : $row->stock.' restant(s)' }}</x-badge>
                    </li>
                @empty
                    <li class="px-6 py-8 text-center text-sm text-sand-500">Tous les stocks sont confortables.</li>
                @endforelse
            </ul>
        </x-admin.card>
    </div>
</x-admin-layout>
