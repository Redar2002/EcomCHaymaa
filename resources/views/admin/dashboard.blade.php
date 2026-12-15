@php
    $max = max(1, collect($salesChart)->max('total'));
    $chartTotal = collect($salesChart)->sum('total');
@endphp
<x-admin-layout title="Tableau de bord">
    <x-admin.page-header title="Tableau de bord" :eyebrow="now()->translatedFormat('l d F Y')" :subtitle="'Bonjour '.auth()->user()->name.', voici l\'activité de la boutique.'">
        <x-slot:actions>
            <x-button :href="route('admin.orders.index')" variant="outline" size="sm" icon="clipboard">Commandes</x-button>
            <x-button :href="route('admin.products.create')" size="sm" icon="plus">Nouveau produit</x-button>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-admin.stat-card label="Chiffre d'affaires" :value="format_mad($stats['revenue'])" icon="cash" tone="primary" hint="Hors commandes annulées" />
        <x-admin.stat-card label="Commandes" :value="$stats['orders']" icon="clipboard" tone="sand" :hint="$stats['pending'].' en attente'" />
        <x-admin.stat-card label="Clients inscrits" :value="$stats['customers']" icon="users" tone="sage" />
        <x-admin.stat-card label="Produits en rupture" :value="$stats['outOfStock']" icon="alert" :tone="$stats['outOfStock'] ? 'red' : 'sage'" :hint="$stats['outOfStock'] ? 'À réapprovisionner' : 'Tout est en stock'" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <x-admin.card title="Ventes des 14 derniers jours" class="xl:col-span-2">
            <x-slot:actions>
                <div class="text-right">
                    <p class="font-display text-lg font-medium tabular-nums text-ink-900">{{ format_mad($chartTotal) }}</p>
                    <p class="text-2xs text-ink-500">{{ collect($salesChart)->sum('count') }} commande(s)</p>
                </div>
            </x-slot:actions>
            <div class="relative">
                {{-- Lignes de repère --}}
                <div class="pointer-events-none absolute inset-0 flex flex-col justify-between" aria-hidden="true">
                    @foreach ([1, 0.5, 0] as $tick)
                        <div class="flex items-center gap-3">
                            <span class="w-14 shrink-0 text-right text-2xs tabular-nums text-ink-400">{{ number_format($max * $tick, 0, ',', ' ') }}</span>
                            <span class="h-px flex-1 {{ $tick === 0 ? 'bg-ink-200' : 'border-t border-dashed border-ink-100' }}"></span>
                        </div>
                    @endforeach
                </div>
                <div class="relative ml-[4.25rem] flex h-60 items-end gap-1.5 sm:gap-2.5" role="img" aria-label="Graphique des ventes sur 14 jours, total {{ format_mad($chartTotal) }}">
                    @foreach ($salesChart as $day)
                        <div class="group relative flex h-full flex-1 flex-col justify-end">
                            <div class="pointer-events-none absolute -top-2 left-1/2 z-10 hidden -translate-x-1/2 -translate-y-full whitespace-nowrap rounded-lg bg-ink-900 px-3 py-1.5 text-xs text-white shadow-lift group-hover:block">
                                {{ $day['label'] }} : {{ format_mad($day['total']) }} ({{ $day['count'] }} cmd)
                            </div>
                            <div class="w-full rounded-t-md transition-colors {{ $loop->last ? 'bg-primary-500' : ($day['total'] == 0 ? 'bg-ink-100' : 'bg-sage-300 group-hover:bg-primary-400') }}" style="height: {{ max(2, round($day['total'] / $max * 100)) }}%"></div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="ml-[4.25rem] mt-3 flex gap-1.5 text-2xs text-ink-500 sm:gap-2.5 sm:text-xs">
                @foreach ($salesChart as $day)
                    <span class="flex-1 text-center tabular-nums {{ $loop->index % 2 ? 'hidden sm:block' : '' }}">{{ $day['date']->format('d/m') }}</span>
                @endforeach
            </div>
            <div class="mt-5 flex items-center gap-5 border-t border-ink-100 pt-4 text-xs text-ink-500">
                <span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-sm bg-sage-300"></span> Jours précédents</span>
                <span class="flex items-center gap-2"><span class="h-2.5 w-2.5 rounded-sm bg-primary-500"></span> Aujourd'hui</span>
            </div>
        </x-admin.card>

        <x-admin.card title="Meilleures ventes" :padding="false">
            <ul class="divide-y divide-ink-100">
                @forelse ($bestSellers as $item)
                    <li class="flex items-center justify-between gap-3 px-6 py-3.5 text-sm">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-cream-200 text-2xs font-semibold text-ink-700">{{ $loop->iteration }}</span>
                            <div class="min-w-0">
                            <p class="truncate font-medium text-ink-900">{{ $item->product_name }}</p>
                            <p class="text-xs tabular-nums text-ink-500">{{ format_mad($item->revenue) }}</p>
                            </div>
                        </div>
                        <span class="shrink-0 text-xs font-medium tabular-nums text-ink-700">{{ $item->sold }} vendus</span>
                    </li>
                @empty
                    <li class="px-6 py-8 text-center text-sm text-ink-500">Aucune vente pour le moment.</li>
                @endforelse
            </ul>
        </x-admin.card>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <x-admin.card title="Dernières commandes" :padding="false" class="xl:col-span-2">
            <x-slot:actions><a href="{{ route('admin.orders.index') }}" class="link text-sm">Tout voir</a></x-slot:actions>
            <div class="overflow-x-auto">
                <table class="table-base">
                    <tbody>
                        @forelse ($latestOrders as $order)
                            <tr>
                                <td class="!pl-6"><a href="{{ route('admin.orders.show', $order) }}" class="font-medium text-ink-900 hover:text-primary-700">{{ $order->number }}</a><span class="block text-xs text-ink-500">{{ $order->created_at->diffForHumans() }}</span></td>
                                <td>{{ $order->customer_name }}<span class="block text-xs text-ink-500">{{ $order->city }}</span></td>
                                <td><x-badge :color="$order->status->color()" dot>{{ $order->status->label() }}</x-badge></td>
                                <td class="!pr-6 text-right font-medium tabular-nums text-ink-900">{{ format_mad($order->total) }}</td>
                            </tr>
                        @empty
                            <x-admin.empty>Aucune commande.</x-admin.empty>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-admin.card>

        <x-admin.card :title="'Stocks faibles (≤ '.$lowStockThreshold.')'" :padding="false">
            <ul class="divide-y divide-ink-100">
                @forelse ($lowStock as $row)
                    <li class="flex items-center justify-between gap-3 px-6 py-3.5 text-sm">
                        <a href="{{ route('admin.products.edit', $row->product) }}" class="min-w-0 hover:text-primary-700">
                            <p class="truncate font-medium text-ink-900">{{ $row->product->name }}</p>
                            <p class="text-xs text-ink-500">Taille {{ $row->size }}</p>
                        </a>
                        <x-badge :color="$row->stock === 0 ? 'red' : 'amber'" dot>{{ $row->stock === 0 ? 'Rupture' : $row->stock.' restant(s)' }}</x-badge>
                    </li>
                @empty
                    <li class="px-6 py-8 text-center text-sm text-ink-500">Tous les stocks sont confortables.</li>
                @endforelse
            </ul>
        </x-admin.card>
    </div>
</x-admin-layout>
