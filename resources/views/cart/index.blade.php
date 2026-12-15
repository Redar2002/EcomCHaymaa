<x-app-layout title="Mon panier">
    <div class="container-page py-8">
        <x-breadcrumbs :items="['Panier' => null]" />
        <h1 class="mt-4 font-display text-3xl font-semibold sm:text-4xl">Mon panier</h1>

        @if ($summary->isEmpty())
            <div class="card mt-8 flex flex-col items-center px-6 py-16 text-center">
                <span class="flex h-20 w-20 items-center justify-center rounded-full bg-primary-50 text-primary-500"><x-icon name="bag" class="h-10 w-10" /></span>
                <h2 class="mt-5 text-xl font-semibold">Votre panier est vide</h2>
                <p class="mt-2 max-w-sm text-sand-600">Laissez-vous tenter par nos pyjamas tout doux et nos ensembles cosy.</p>
                <x-button :href="route('shop.index')" variant="gradient" class="mt-6">Découvrir la boutique</x-button>
            </div>
        @else
            <div class="mt-8 grid gap-8 lg:grid-cols-[1fr_380px]">
                <div class="space-y-4">
                    @include('partials.shipping-progress')

                    <ul class="divide-y divide-sand-200 rounded-3xl bg-white shadow-soft">
                        @foreach ($summary->lines as $line)
                            <li class="flex gap-4 p-4 sm:p-5">
                                <a href="{{ route('products.show', $line->product) }}" class="shrink-0">
                                    <img src="{{ $line->product->imageUrl() }}" alt="{{ $line->product->name }}" class="h-28 w-24 rounded-2xl object-cover sm:h-32 sm:w-28">
                                </a>
                                <div class="flex flex-1 flex-col">
                                    <div class="flex items-start justify-between gap-3">
                                        <div>
                                            <a href="{{ route('products.show', $line->product) }}" class="font-display font-medium hover:text-primary-600">{{ $line->product->name }}</a>
                                            <p class="mt-0.5 text-sm text-sand-600">Taille {{ $line->size }} · {{ $line->product->materialLabel() }}</p>
                                            <x-price :product="$line->product" size="sm" class="mt-1" />
                                        </div>
                                        <form method="POST" action="{{ route('cart.destroy', $line->key) }}">
                                            @csrf @method('DELETE')
                                            <button class="rounded-full p-2 text-sand-500 hover:bg-red-50 hover:text-red-600" aria-label="Retirer {{ $line->product->name }}"><x-icon name="trash" class="h-5 w-5" /></button>
                                        </form>
                                    </div>
                                    @if (! $line->isAvailable())
                                        <p class="mt-2 text-sm font-medium text-red-600">
                                            {{ $line->availableStock > 0 ? 'Stock insuffisant : '.$line->availableStock.' pièce(s) disponible(s).' : 'Cette taille est en rupture de stock.' }}
                                        </p>
                                    @endif
                                    <div class="mt-auto flex items-end justify-between pt-3">
                                        <form method="POST" action="{{ route('cart.update', $line->key) }}" class="flex items-center gap-2">
                                            @csrf @method('PATCH')
                                            <label for="qty-{{ $loop->index }}" class="text-sm text-sand-600">Qté</label>
                                            <select id="qty-{{ $loop->index }}" name="quantity" onchange="this.form.submit()" class="rounded-full border-sand-300 py-1.5 pl-4 pr-9 text-sm focus:border-primary-400 focus:ring-primary-300">
                                                @for ($q = 1; $q <= max($line->maxQuantity(), $line->quantity, 1); $q++)
                                                    <option value="{{ $q }}" @selected($q === $line->quantity)>{{ $q }}</option>
                                                @endfor
                                            </select>
                                            <noscript><x-button size="sm" variant="secondary">OK</x-button></noscript>
                                        </form>
                                        <p class="font-semibold">{{ format_mad($line->total()) }}</p>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <a href="{{ route('shop.index') }}" class="link text-sm">← Continuer mes achats</a>
                        <form method="POST" action="{{ route('cart.clear') }}">
                            @csrf @method('DELETE')
                            <button class="text-sm text-sand-500 hover:text-red-600">Vider le panier</button>
                        </form>
                    </div>
                </div>

                <aside class="lg:sticky lg:top-24 lg:self-start">
                    <div class="rounded-3xl bg-white p-6 shadow-soft">
                        <h2 class="mb-4 text-lg font-semibold">Récapitulatif</h2>
                        @include('partials.cart-totals')
                        @if ($summary->hasUnavailableLines())
                            <x-alert type="warning" class="mt-4">Certains articles ne sont plus disponibles en quantité suffisante. Ajustez votre panier pour continuer.</x-alert>
                        @else
                            <x-button :href="route('checkout.create')" variant="gradient" size="lg" class="mt-6 w-full">Passer commande</x-button>
                        @endif
                        <p class="mt-4 flex items-center justify-center gap-2 text-xs text-sand-600"><x-icon name="cash" class="h-4 w-4" /> Paiement à la livraison, en toute sérénité</p>
                    </div>
                </aside>
            </div>
        @endif
    </div>
</x-app-layout>
