@php
    $pageTitle = $filters['segment'] ? \App\Enums\Segment::from($filters['segment'])->label() : 'Boutique';
    $currentCategory = $filters['categorie'] ? $categories->firstWhere('slug', $filters['categorie']) : null;
    if ($currentCategory) { $pageTitle = $currentCategory->name; }
    $link = fn (array $changes) => route('shop.index', array_filter(array_merge(\Illuminate\Support\Arr::except($query, ['page']), $changes), fn ($v) => $v !== null && $v !== ''));
    $intro = $currentCategory?->description ?: 'Des matières douces et des coupes pensées pour se sentir bien chez soi, du matin au soir.';
@endphp
<x-app-layout :title="$pageTitle">
    <div x-data="{ filters: false }" @keydown.escape.window="filters = false">
        {{-- En-tête de page --}}
        <header class="border-b border-ink-100 bg-cream-200/60">
            <div class="container-page py-10 sm:py-14">
                <x-breadcrumbs :items="[$pageTitle => null]" />
                <div class="mt-5 max-w-2xl">
                    <p class="eyebrow">{{ $filters['segment'] ? 'Collection' : 'Toute la boutique' }}</p>
                    <h1 class="display-title mt-3">{{ $pageTitle }}</h1>
                    <p class="lead mt-3">{{ \Illuminate\Support\Str::limit($intro, 180) }}</p>
                </div>

                {{-- Raccourcis segments --}}
                <nav class="scrollbar-none -mx-5 mt-8 flex gap-2 overflow-x-auto px-5 sm:mx-0 sm:px-0" aria-label="Pour qui ?">
                    <a href="{{ $link(['segment' => null]) }}" class="chip shrink-0 {{ ! $filters['segment'] ? 'chip-active' : '' }}" @if (! $filters['segment']) aria-current="page" @endif>Tous</a>
                    @foreach ($segments as $value => $label)
                        <a href="{{ $link(['segment' => $value]) }}" class="chip shrink-0 {{ $filters['segment'] === $value ? 'chip-active' : '' }}" @if ($filters['segment'] === $value) aria-current="page" @endif>{{ $label }}</a>
                    @endforeach
                    <a href="{{ $link(['promo' => $filters['promo'] ? null : 1]) }}" class="chip shrink-0 {{ $filters['promo'] ? 'chip-active' : '' }}">
                        <x-icon name="tag" class="h-3.5 w-3.5" /> Promotions
                    </a>
                </nav>
            </div>
        </header>

        <div class="container-page py-8 sm:py-10">
            {{-- Barre d'outils --}}
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <button type="button" class="btn btn-md btn-outline lg:hidden" @click="filters = true" aria-controls="shop-filters" :aria-expanded="filters">
                        <x-icon name="filter" class="h-4 w-4" /> Filtres
                        @if (count($activeFilters))
                            <span class="ml-0.5 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-primary-500 px-1.5 text-2xs font-semibold text-white">{{ count($activeFilters) }}</span>
                        @endif
                    </button>
                    <p class="hidden text-sm text-ink-500 sm:block"><span class="font-semibold text-ink-900">{{ $products->total() }}</span> article{{ $products->total() > 1 ? 's' : '' }}</p>
                </div>

                <form method="GET" action="{{ route('shop.index') }}" class="flex items-center gap-2">
                    @foreach (\Illuminate\Support\Arr::except($query, ['tri', 'page']) as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <label for="tri" class="hidden text-sm text-ink-500 sm:block">Trier par</label>
                    <select id="tri" name="tri" onchange="this.form.submit()" class="form-control w-auto rounded-full py-2 pl-4 pr-10 text-sm">
                        @foreach ($sorts as $value => $label)
                            <option value="{{ $value }}" @selected($filters['tri'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <noscript><x-button size="sm">OK</x-button></noscript>
                </form>
            </div>

            {{-- Filtres actifs --}}
            @if ($activeFilters)
                <div class="mt-5 flex flex-wrap items-center gap-2" aria-label="Filtres actifs">
                    @foreach ($activeFilters as $active)
                        <a href="{{ $active['url'] }}" class="chip chip-active" title="Retirer ce filtre">
                            {{ $active['label'] }} <x-icon name="x" class="h-3.5 w-3.5" /><span class="sr-only">(retirer)</span>
                        </a>
                    @endforeach
                    <a href="{{ route('shop.index') }}" class="link-quiet ml-1 text-sm">Tout effacer</a>
                </div>
            @endif

            <div class="mt-8 grid gap-10 lg:grid-cols-[248px_1fr]">
                {{-- Filtres : tiroir sur mobile, colonne sur desktop --}}
                <div x-show="filters" x-cloak x-transition.opacity class="fixed inset-0 z-40 bg-ink-900/40 lg:hidden" @click="filters = false"></div>
                <aside id="shop-filters" :class="filters ? 'translate-y-0' : 'translate-y-full lg:translate-y-0'"
                       class="fixed inset-x-0 bottom-0 z-50 max-h-[88vh] translate-y-full overflow-y-auto rounded-t-3xl bg-cream-50 px-6 pb-8 pt-3 shadow-lift transition-transform duration-300 ease-soft lg:static lg:z-auto lg:max-h-none lg:translate-y-0 lg:overflow-visible lg:rounded-none lg:bg-transparent lg:p-0 lg:shadow-none"
                       aria-label="Filtres">
                    <div class="sticky top-0 z-10 -mx-6 mb-4 bg-cream-50 px-6 pb-3 pt-2 lg:hidden">
                        <span class="mx-auto block h-1 w-10 rounded-full bg-ink-200" aria-hidden="true"></span>
                        <div class="mt-3 flex items-center justify-between">
                            <h2 class="text-lg font-semibold">Filtrer</h2>
                            <button type="button" @click="filters = false" class="btn-icon" aria-label="Fermer les filtres"><x-icon name="x" class="h-5 w-5" /></button>
                        </div>
                    </div>

                    <form method="GET" action="{{ route('shop.index') }}" class="divide-y divide-ink-100 lg:sticky lg:top-28">
                        <div class="pb-6">
                            <label for="q" class="form-label">Recherche</label>
                            <div class="relative">
                                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-400" />
                                <input id="q" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Nom du produit…" class="form-control pl-10">
                            </div>
                        </div>

                        <div role="group" aria-labelledby="fg-1" class="py-6">
                            <p id="fg-1" class="eyebrow mb-3 text-ink-500">Catégorie</p>
                            <ul class="-mx-3 space-y-0.5 text-sm">
                                <li><a href="{{ $link(['categorie' => null]) }}" class="flex items-center justify-between rounded-xl px-3 py-2 transition {{ ! $filters['categorie'] ? 'bg-white font-semibold text-ink-900 shadow-soft' : 'text-ink-600 hover:bg-white/70 hover:text-ink-900' }}">Toutes les catégories</a></li>
                                @foreach ($categories as $category)
                                    @php $on = $filters['categorie'] === $category->slug; @endphp
                                    <li>
                                        <a href="{{ $link(['categorie' => $category->slug]) }}" class="flex items-center justify-between rounded-xl px-3 py-2 transition {{ $on ? 'bg-white font-semibold text-ink-900 shadow-soft' : 'text-ink-600 hover:bg-white/70 hover:text-ink-900' }}" @if ($on) aria-current="page" @endif>
                                            {{ $category->name }}
                                            @if ($on)<span class="h-1.5 w-1.5 rounded-full bg-primary-500" aria-hidden="true"></span>@endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                            @if ($filters['categorie'])<input type="hidden" name="categorie" value="{{ $filters['categorie'] }}">@endif
                            @if ($filters['segment'])<input type="hidden" name="segment" value="{{ $filters['segment'] }}">@endif
                        </div>

                        <div class="py-6">
                            <label for="matiere" class="eyebrow mb-3 block text-ink-500">Matière</label>
                            <select id="matiere" name="matiere" class="form-control">
                                <option value="">Toutes les matières</option>
                                @foreach ($materials as $value => $label)
                                    <option value="{{ $value }}" @selected($filters['matiere'] === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div role="group" aria-labelledby="fg-2" class="py-6">
                            <p id="fg-2" class="eyebrow mb-3 text-ink-500">Taille disponible</p>
                            <div class="flex flex-wrap gap-2">
                                <label class="cursor-pointer">
                                    <input type="radio" name="taille" value="" class="peer sr-only" @checked(! $filters['taille'])>
                                    <span class="flex h-9 min-w-10 items-center justify-center whitespace-nowrap rounded-full border border-ink-200 bg-white px-3 text-xs font-medium text-ink-600 transition hover:border-ink-400 peer-checked:border-ink-900 peer-checked:bg-ink-900 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-primary-300">Toutes</span>
                                </label>
                                @foreach ($sizes as $size)
                                    <label class="cursor-pointer">
                                        <input type="radio" name="taille" value="{{ $size }}" class="peer sr-only" @checked($filters['taille'] === $size)>
                                        <span class="flex h-9 min-w-10 items-center justify-center whitespace-nowrap rounded-full border border-ink-200 bg-white px-3 text-sm font-medium text-ink-700 transition hover:border-ink-400 peer-checked:border-ink-900 peer-checked:bg-ink-900 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-primary-300">{{ $size }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div role="group" aria-labelledby="fg-3" class="py-6">
                            <p id="fg-3" class="eyebrow mb-3 text-ink-500">Prix (MAD)</p>
                            <div class="flex items-center gap-2">
                                <label for="prix_min" class="sr-only">Prix minimum</label>
                                <input id="prix_min" type="number" min="0" step="1" name="prix_min" value="{{ $filters['prix_min'] }}" placeholder="Min" class="form-control">
                                <span class="text-ink-400" aria-hidden="true">–</span>
                                <label for="prix_max" class="sr-only">Prix maximum</label>
                                <input id="prix_max" type="number" min="0" step="1" name="prix_max" value="{{ $filters['prix_max'] }}" placeholder="Max" class="form-control">
                            </div>
                        </div>

                        <div class="py-6">
                            <label class="flex cursor-pointer items-center justify-between gap-3 text-sm font-medium text-ink-800">
                                Uniquement les promotions
                                <span class="relative inline-flex">
                                    <input type="checkbox" name="promo" value="1" @checked($filters['promo']) class="peer sr-only">
                                    <span class="h-6 w-11 rounded-full bg-ink-200 transition peer-checked:bg-primary-500 peer-focus-visible:ring-2 peer-focus-visible:ring-primary-300 peer-focus-visible:ring-offset-2"></span>
                                    <span class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow-soft transition peer-checked:translate-x-5"></span>
                                </span>
                            </label>
                        </div>

                        @if ($filters['tri'] !== 'nouveautes')<input type="hidden" name="tri" value="{{ $filters['tri'] }}">@endif
                        <div class="space-y-3 pt-6">
                            <x-button class="w-full">Appliquer les filtres</x-button>
                            @if ($activeFilters)
                                <a href="{{ route('shop.index') }}" class="btn btn-md btn-ghost w-full">Réinitialiser</a>
                            @endif
                        </div>
                    </form>
                </aside>

                {{-- Grille --}}
                <div>
                    @if ($products->isEmpty())
                        <div class="card flex flex-col items-center px-6 py-16 text-center">
                            <span class="flex h-16 w-16 items-center justify-center rounded-full bg-sage-100 text-sage-700"><x-icon name="search" class="h-7 w-7" /></span>
                            <h2 class="mt-5 text-xl font-semibold">Aucun article ne correspond</h2>
                            <p class="mt-2 max-w-sm text-ink-500">Essayez d'élargir vos critères ou de retirer certains filtres.</p>
                            <x-button :href="route('shop.index')" variant="outline" class="mt-6">Réinitialiser les filtres</x-button>
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-x-4 gap-y-10 sm:gap-x-6 xl:grid-cols-3 2xl:grid-cols-4">
                            @foreach ($products as $product)
                                <x-product-card :product="$product" data-reveal style="--reveal-delay: {{ $loop->index % 3 * 70 }}ms" />
                            @endforeach
                        </div>
                        <div class="mt-14">{{ $products->links() }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
