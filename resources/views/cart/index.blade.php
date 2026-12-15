<x-app-layout title="Mon panier">
    <div class="container-page pb-32 pt-8 sm:pt-10 lg:pb-16">
        @unless ($summary->isEmpty())
            @include('partials.checkout-steps', ['current' => 1])
        @endunless
        <div class="mt-6 flex items-baseline justify-between gap-4">
            <h1 class="display-title text-4xl sm:text-5xl">Mon panier</h1>
            @unless ($summary->isEmpty())
                <p class="text-sm text-ink-500">{{ $summary->count() }} article{{ $summary->count() > 1 ? 's' : '' }}</p>
            @endunless
        </div>

        @if ($summary->isEmpty())
            <div class="mt-10 flex flex-col items-center rounded-3xl bg-white px-6 py-20 text-center shadow-ring">
                <span class="flex h-20 w-20 items-center justify-center rounded-full bg-sand-100 text-camel-700"><x-icon name="bag" class="h-9 w-9" /></span>
                <h2 class="mt-6 text-2xl font-medium">Votre panier est vide</h2>
                <p class="mt-2 max-w-sm text-ink-500">Laissez-vous tenter par nos pyjamas tout doux et nos ensembles cosy.</p>
                <x-button :href="route('shop.index')" variant="primary" size="lg" iconRight="arrow-right" class="mt-8">Découvrir la boutique</x-button>
            </div>
        @else
            <div class="mt-8 grid gap-10 lg:grid-cols-[1fr_380px] lg:gap-12">
                <div>
                    @include('partials.shipping-progress')

                    <ul class="mt-6 divide-y divide-ink-100 border-y border-ink-100">
                        @foreach ($summary->lines as $line)
                            <li class="flex gap-4 py-6 sm:gap-6">
                                <a href="{{ route('products.show', $line->product) }}" class="shrink-0 overflow-hidden rounded-2xl bg-cream-200">
                                    <img src="{{ $line->product->imageUrl() }}" alt="{{ $line->product->name }}" class="h-32 w-24 object-cover transition duration-500 hover:scale-105 sm:h-40 sm:w-32">
                                </a>
                                <div class="flex min-w-0 flex-1 flex-col">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="eyebrow text-2xs text-ink-500">{{ $line->product->materialLabel() }}</p>
                                            <a href="{{ route('products.show', $line->product) }}" class="mt-1 block font-medium text-ink-900 transition hover:text-primary-700">{{ $line->product->name }}</a>
                                            <p class="mt-1 text-sm text-ink-500">Taille <span class="font-medium text-ink-700">{{ $line->size }}</span></p>
                                            <x-price :product="$line->product" size="sm" class="mt-1.5" />
                                        </div>
                                        <form method="POST" action="{{ route('cart.destroy', $line->key) }}">
                                            @csrf @method('DELETE')
                                            <button class="btn-icon h-9 w-9 text-ink-400 hover:bg-red-50 hover:text-red-600" aria-label="Retirer {{ $line->product->name }}"><x-icon name="trash" class="h-4 w-4" /></button>
                                        </form>
                                    </div>
                                    @if (! $line->isAvailable())
                                        <p class="mt-2 flex items-center gap-1.5 text-sm font-medium text-red-700">
                                            <x-icon name="alert" class="h-4 w-4" />
                                            {{ $line->availableStock > 0 ? 'Stock insuffisant : '.$line->availableStock.' pièce(s) disponible(s).' : 'Cette taille est en rupture de stock.' }}
                                        </p>
                                    @endif
                                    <div class="mt-auto flex items-end justify-between gap-3 pt-4">
                                        <form method="POST" action="{{ route('cart.update', $line->key) }}" class="flex items-center gap-2">
                                            @csrf @method('PATCH')
                                            <label for="qty-{{ $loop->index }}" class="text-sm text-ink-500">Qté</label>
                                            <select id="qty-{{ $loop->index }}" name="quantity" onchange="this.form.submit()" class="form-control w-auto rounded-full py-1.5 pl-4 pr-9 text-sm">
                                                @for ($q = 1; $q <= max($line->maxQuantity(), $line->quantity, 1); $q++)
                                                    <option value="{{ $q }}" @selected($q === $line->quantity)>{{ $q }}</option>
                                                @endfor
                                            </select>
                                            <noscript><x-button size="sm" variant="outline">OK</x-button></noscript>
                                        </form>
                                        <p class="font-semibold tabular-nums text-ink-900">{{ format_mad($line->total()) }}</p>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                        <a href="{{ route('shop.index') }}" class="link-quiet inline-flex items-center gap-2 text-sm"><x-icon name="arrow-left" class="h-4 w-4" /> Continuer mes achats</a>
                        <form method="POST" action="{{ route('cart.clear') }}">
                            @csrf @method('DELETE')
                            <button class="text-sm text-ink-500 underline-offset-4 transition hover:text-red-700 hover:underline">Vider le panier</button>
                        </form>
                    </div>
                </div>

                <aside class="lg:sticky lg:top-28 lg:self-start">
                    <div class="rounded-3xl bg-white p-6 shadow-soft sm:p-7">
                        <h2 class="text-lg font-medium">Récapitulatif</h2>
                        <div class="mt-5">@include('partials.cart-totals')</div>
                        @if ($summary->hasUnavailableLines())
                            <x-alert type="warning" class="mt-5">Certains articles ne sont plus disponibles en quantité suffisante. Ajustez votre panier pour continuer.</x-alert>
                        @else
                            <x-button :href="route('checkout.create')" variant="primary" size="lg" iconRight="arrow-right" class="mt-6 w-full">Passer commande</x-button>
                        @endif
                        <ul class="mt-6 space-y-2.5 border-t border-ink-100 pt-5 text-xs text-ink-500">
                            <li class="flex items-center gap-2"><x-icon name="cash" class="h-4 w-4 text-ink-400" /> Paiement à la livraison, en toute sérénité</li>
                            <li class="flex items-center gap-2"><x-icon name="return" class="h-4 w-4 text-ink-400" /> Échange possible sous 7 jours</li>
                            <li class="flex items-center gap-2"><x-icon name="lock" class="h-4 w-4 text-ink-400" /> Vos données restent confidentielles</li>
                        </ul>
                    </div>
                </aside>
            </div>

            {{-- Récapitulatif collant (mobile) --}}
            @unless ($summary->hasUnavailableLines())
                <div class="fixed inset-x-0 bottom-0 z-30 border-t border-ink-100 bg-cream-50/95 px-5 py-3 backdrop-blur lg:hidden">
                    <div class="flex items-center gap-4">
                        <div class="flex-1">
                            <p class="text-xs text-ink-500">Total TTC</p>
                            <p class="font-semibold tabular-nums text-ink-900">{{ format_mad($summary->total()) }}</p>
                        </div>
                        <x-button :href="route('checkout.create')" variant="primary" iconRight="arrow-right">Commander</x-button>
                    </div>
                </div>
            @endunless
        @endif
    </div>
</x-app-layout>
