@php
    $pageTitle = $filters['segment'] ? \App\Enums\Segment::from($filters['segment'])->label() : 'Boutique';
    $currentCategory = $filters['categorie'] ? $categories->firstWhere('slug', $filters['categorie']) : null;
    if ($currentCategory) { $pageTitle = $currentCategory->name; }
    $link = fn (array $changes) => route('shop.index', array_filter(array_merge(\Illuminate\Support\Arr::except($query, ['page']), $changes), fn ($v) => $v !== null && $v !== ''));
@endphp
<x-app-layout :title="$pageTitle">
    <div class="container-page py-8" x-data="{ filters: false }">
        <x-breadcrumbs :items="[$pageTitle => null]" />

        <div class="mt-4 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl font-semibold sm:text-4xl">{{ $pageTitle }}</h1>
                <p class="mt-1 text-sand-600">{{ $products->total() }} article{{ $products->total() > 1 ? 's' : '' }}</p>
            </div>
            <div class="flex items-center gap-2">
                <x-button type="button" variant="secondary" icon="filter" class="lg:hidden" @click="filters = true">Filtres</x-button>
                <form method="GET" action="{{ route('shop.index') }}" class="flex items-center gap-2">
                    @foreach (\Illuminate\Support\Arr::except($query, ['tri', 'page']) as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <label for="tri" class="hidden text-sm text-sand-600 sm:block">Trier par</label>
                    <select id="tri" name="tri" onchange="this.form.submit()" class="rounded-full border-sand-300 bg-white py-2 pl-4 pr-10 text-sm focus:border-primary-400 focus:ring-primary-300">
                        @foreach ($sorts as $value => $label)
                            <option value="{{ $value }}" @selected($filters['tri'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <noscript><x-button size="sm">OK</x-button></noscript>
                </form>
            </div>
        </div>

        {{-- Filtres actifs --}}
        @if ($activeFilters)
            <div class="mt-5 flex flex-wrap items-center gap-2" aria-label="Filtres actifs">
                @foreach ($activeFilters as $active)
                    <a href="{{ $active['url'] }}" class="chip chip-active" title="Retirer ce filtre">
                        {{ $active['label'] }} <x-icon name="x" class="h-3.5 w-3.5" /><span class="sr-only">(retirer)</span>
                    </a>
                @endforeach
                <a href="{{ route('shop.index') }}" class="ml-1 text-sm font-medium text-sand-600 underline-offset-4 hover:text-primary-600 hover:underline">Tout effacer</a>
            </div>
        @endif

        <div class="mt-8 grid gap-8 lg:grid-cols-[260px_1fr]">
            {{-- Filtres --}}
            <div x-show="filters" x-cloak class="fixed inset-0 z-40 bg-sand-900/40 lg:hidden" @click="filters = false"></div>
            <aside :class="filters ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
                   class="fixed inset-y-0 left-0 z-50 w-80 max-w-[85%] -translate-x-full overflow-y-auto bg-sand-50 p-6 shadow-cosy transition-transform duration-300 lg:static lg:z-auto lg:w-auto lg:max-w-none lg:translate-x-0 lg:overflow-visible lg:bg-transparent lg:p-0 lg:shadow-none">
                <div class="mb-6 flex items-center justify-between lg:hidden">
                    <h2 class="text-lg font-semibold">Filtres</h2>
                    <button type="button" @click="filters = false" class="rounded-full p-2" aria-label="Fermer les filtres"><x-icon name="x" class="h-6 w-6" /></button>
                </div>

                <form method="GET" action="{{ route('shop.index') }}" class="space-y-7">
                    <div>
                        <label for="q" class="form-label">Recherche</label>
                        <input id="q" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Nom du produit…" class="form-control">
                    </div>

                    <fieldset>
                        <legend class="form-label">Pour qui ?</legend>
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ $link(['segment' => null]) }}" class="chip {{ ! $filters['segment'] ? 'chip-active' : '' }}">Tous</a>
                            @foreach ($segments as $value => $label)
                                <a href="{{ $link(['segment' => $value]) }}" class="chip {{ $filters['segment'] === $value ? 'chip-active' : '' }}">{{ $label }}</a>
                            @endforeach
                        </div>
                        @if ($filters['segment'])<input type="hidden" name="segment" value="{{ $filters['segment'] }}">@endif
                    </fieldset>

                    <fieldset>
                        <legend class="form-label">Catégorie</legend>
                        <ul class="space-y-1 text-sm">
                            <li><a href="{{ $link(['categorie' => null]) }}" class="block rounded-xl px-3 py-1.5 {{ ! $filters['categorie'] ? 'bg-primary-50 font-semibold text-primary-700' : 'hover:bg-sand-200/60' }}">Toutes les catégories</a></li>
                            @foreach ($categories as $category)
                                <li><a href="{{ $link(['categorie' => $category->slug]) }}" class="block rounded-xl px-3 py-1.5 {{ $filters['categorie'] === $category->slug ? 'bg-primary-50 font-semibold text-primary-700' : 'hover:bg-sand-200/60' }}">{{ $category->name }}</a></li>
                            @endforeach
                        </ul>
                        @if ($filters['categorie'])<input type="hidden" name="categorie" value="{{ $filters['categorie'] }}">@endif
                    </fieldset>

                    <div>
                        <label for="matiere" class="form-label">Matière</label>
                        <select id="matiere" name="matiere" class="form-control">
                            <option value="">Toutes les matières</option>
                            @foreach ($materials as $value => $label)
                                <option value="{{ $value }}" @selected($filters['matiere'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="taille" class="form-label">Taille disponible</label>
                        <select id="taille" name="taille" class="form-control">
                            <option value="">Toutes les tailles</option>
                            @foreach ($sizes as $size)
                                <option value="{{ $size }}" @selected($filters['taille'] === $size)>{{ $size }}</option>
                            @endforeach
                        </select>
                    </div>

                    <fieldset>
                        <legend class="form-label">Prix (MAD)</legend>
                        <div class="flex items-center gap-2">
                            <label for="prix_min" class="sr-only">Prix minimum</label>
                            <input id="prix_min" type="number" min="0" step="1" name="prix_min" value="{{ $filters['prix_min'] }}" placeholder="Min" class="form-control">
                            <span class="text-sand-500">–</span>
                            <label for="prix_max" class="sr-only">Prix maximum</label>
                            <input id="prix_max" type="number" min="0" step="1" name="prix_max" value="{{ $filters['prix_max'] }}" placeholder="Max" class="form-control">
                        </div>
                    </fieldset>

                    <label class="flex cursor-pointer items-center gap-3 text-sm font-medium">
                        <input type="checkbox" name="promo" value="1" @checked($filters['promo']) class="h-5 w-5 rounded-md border-sand-300 text-primary-500 focus:ring-primary-300">
                        Uniquement les promotions
                    </label>

                    @if ($filters['tri'] !== 'nouveautes')<input type="hidden" name="tri" value="{{ $filters['tri'] }}">@endif
                    <x-button class="w-full">Appliquer les filtres</x-button>
                </form>
            </aside>

            {{-- Grille --}}
            <div>
                @if ($products->isEmpty())
                    <div class="card flex flex-col items-center px-6 py-16 text-center">
                        <span class="flex h-16 w-16 items-center justify-center rounded-full bg-primary-50 text-primary-500"><x-icon name="search" class="h-8 w-8" /></span>
                        <h2 class="mt-4 text-xl font-semibold">Aucun article ne correspond</h2>
                        <p class="mt-2 max-w-sm text-sand-600">Essayez d'élargir vos critères ou de retirer certains filtres.</p>
                        <x-button :href="route('shop.index')" variant="soft" class="mt-6">Réinitialiser les filtres</x-button>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-4 sm:gap-6 xl:grid-cols-3">
                        @foreach ($products as $product)
                            <x-product-card :product="$product" />
                        @endforeach
                    </div>
                    <div class="mt-10">{{ $products->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
