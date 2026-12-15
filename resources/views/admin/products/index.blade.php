<x-admin-layout title="Produits">
    <x-admin.page-header title="Produits" :subtitle="$products->total().' produit(s)'">
        <x-slot:actions><x-button :href="route('admin.products.create')" icon="plus">Nouveau produit</x-button></x-slot:actions>
    </x-admin.page-header>

    <form method="GET" class="mb-6 grid gap-3 rounded-2xl bg-white p-4 shadow-ring sm:grid-cols-2 lg:grid-cols-5">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Rechercher un produit…" class="form-control lg:col-span-2" aria-label="Rechercher">
        <select name="categorie" class="form-control" aria-label="Catégorie">
            <option value="">Toutes catégories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) request('categorie') === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <select name="segment" class="form-control" aria-label="Segment">
            <option value="">Tous segments</option>
            @foreach ($segments as $value => $label)
                <option value="{{ $value }}" @selected(request('segment') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <div class="flex gap-2">
            <select name="statut" class="form-control" aria-label="Statut">
                <option value="">Tous statuts</option>
                <option value="actif" @selected(request('statut') === 'actif')>Actifs</option>
                <option value="inactif" @selected(request('statut') === 'inactif')>Inactifs</option>
                <option value="rupture" @selected(request('statut') === 'rupture')>En rupture</option>
            </select>
            <x-button variant="soft" icon="search" aria-label="Filtrer"></x-button>
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl bg-white shadow-ring">
        <div class="overflow-x-auto">
            <table class="table-base">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Stock</th>
                        <th>Statut</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    @if ($url = $product->imageUrl())
                                        <img src="{{ $url }}" alt="" class="h-14 w-12 rounded-xl object-cover">
                                    @else
                                        <span class="flex h-14 w-12 items-center justify-center rounded-xl bg-ink-100 text-ink-500"><x-icon name="photo" /></span>
                                    @endif
                                    <div>
                                        <a href="{{ route('admin.products.edit', $product) }}" class="font-medium hover:text-primary-700">{{ $product->name }}</a>
                                        <p class="text-xs text-ink-500">{{ $product->segment->label() }} · {{ $product->materialLabel() }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-ink-700">{{ $product->category->name }}</td>
                            <td><x-price :product="$product" size="sm" /></td>
                            <td>
                                @php $stock = $product->totalStock(); @endphp
                                <x-badge :color="$stock === 0 ? 'red' : ($stock <= config('shop.low_stock_threshold') ? 'amber' : 'green')">{{ $stock }}</x-badge>
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    <x-badge :color="$product->is_active ? 'green' : 'gray'">{{ $product->is_active ? 'Actif' : 'Inactif' }}</x-badge>
                                    @if ($product->is_featured)<x-badge color="rose">Vedette</x-badge>@endif
                                </div>
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-1">
                                    @if ($product->is_active)
                                        <a href="{{ route('products.show', $product) }}" target="_blank" class="rounded-full p-2 text-ink-500 hover:bg-cream-200 hover:text-primary-700" title="Voir sur la boutique"><x-icon name="eye" class="h-4 w-4" /></a>
                                    @endif
                                    <a href="{{ route('admin.products.edit', $product) }}" class="rounded-full p-2 text-ink-500 hover:bg-cream-200 hover:text-primary-700" title="Modifier"><x-icon name="pencil" class="h-4 w-4" /></a>
                                    <x-confirm-delete :action="route('admin.products.destroy', $product)" icon-only :message="'Le produit « '.$product->name.' » et ses images seront supprimés. Les commandes passées sont conservées.'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-admin.empty>Aucun produit trouvé.</x-admin.empty>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $products->links() }}</div>
</x-admin-layout>
