@php
    $oldCity = old('city', '');
    $isOther = old('city') === '__other' || ($oldCity !== '' && ! in_array($oldCity, $cities, true));
@endphp
<x-app-layout title="Commande">
    <div class="container-page pb-16 pt-8 sm:pt-10">
        <div class="flex flex-wrap items-center justify-between gap-4">
            @include('partials.checkout-steps', ['current' => 2])
            <a href="{{ route('cart.index') }}" class="link-quiet inline-flex items-center gap-2 text-sm"><x-icon name="arrow-left" class="h-4 w-4" /> Retour au panier</a>
        </div>
        <h1 class="display-title mt-6 text-4xl sm:text-5xl">Finaliser ma commande</h1>
        <p class="lead mt-2">Quelques informations et c'est parti. Vous ne payez qu'à la réception.</p>

        <form method="POST" action="{{ route('checkout.store') }}" class="mt-10 grid gap-10 lg:grid-cols-[1fr_400px] lg:gap-12" x-data="{ submitting: false }" @submit="submitting = true">
            @csrf
            <div class="space-y-6">
                @if ($errors->any())
                    <x-alert type="error">Merci de corriger les champs indiqués ci-dessous.</x-alert>
                @endif

                <section class="rounded-3xl bg-white p-6 shadow-soft sm:p-8" aria-labelledby="h-contact">
                    <div class="flex items-start gap-4">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-ink-900 text-sm font-semibold text-white">1</span>
                        <div>
                            <h2 id="h-contact" class="text-lg font-medium">Vos coordonnées</h2>
                            @guest
                                <p class="mt-1 text-sm text-ink-500">Déjà cliente ou client ? <a href="{{ route('login') }}" class="link">Connectez-vous</a> pour retrouver vos commandes.</p>
                            @endguest
                        </div>
                    </div>
                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        <x-input name="customer_name" label="Nom complet" :value="$user?->name" required autocomplete="name" class="sm:col-span-2" />
                        <x-input name="phone" type="tel" label="Téléphone" :value="$user?->phone" required autocomplete="tel" placeholder="06 12 34 56 78" hint="Nous vous appelons pour confirmer la commande." icon="phone" />
                        <x-input name="email" type="email" label="E-mail" :value="$user?->email" required autocomplete="email" hint="Pour recevoir la confirmation et le suivi." icon="mail" />
                    </div>
                </section>

                <section class="rounded-3xl bg-white p-6 shadow-soft sm:p-8" x-data="{ other: @js($isOther) }" aria-labelledby="h-address">
                    <div class="flex items-start gap-4">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-ink-900 text-sm font-semibold text-white">2</span>
                        <div>
                            <h2 id="h-address" class="text-lg font-medium">Adresse de livraison</h2>
                            <p class="mt-1 text-sm text-ink-500">Livraison partout au Maroc, en 24 à 72 h selon la ville.</p>
                        </div>
                    </div>
                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="f_city" class="form-label">Ville <span class="text-camel-600" aria-hidden="true">*</span></label>
                            <select id="f_city" name="city" class="form-control {{ $errors->has('city') ? 'form-control-invalid' : '' }}" @change="other = $event.target.value === '__other'" required @error('city') aria-invalid="true" aria-describedby="f_city_error" @enderror>
                                <option value="">Choisissez votre ville</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city }}" @selected(! $isOther && $oldCity === $city)>{{ $city }}</option>
                                @endforeach
                                <option value="__other" @selected($isOther)>Autre ville…</option>
                            </select>
                            @error('city')<p id="f_city_error" class="form-error">{{ $message }}</p>@enderror
                        </div>
                        <div x-show="other" x-cloak x-transition.opacity>
                            <label for="f_city_other" class="form-label">Précisez la ville</label>
                            <input id="f_city_other" name="city_other" type="text" value="{{ old('city_other', $isOther && $oldCity !== '__other' ? $oldCity : '') }}" class="form-control" :required="other" maxlength="100">
                        </div>
                        <x-textarea name="address" label="Adresse complète" rows="3" required placeholder="N°, rue, quartier, repères…" class="sm:col-span-2" />
                        <x-textarea name="notes" label="Note pour la livraison (facultatif)" rows="2" class="sm:col-span-2" />
                    </div>
                </section>

                <section class="rounded-3xl bg-white p-6 shadow-soft sm:p-8" aria-labelledby="h-payment">
                    <div class="flex items-start gap-4">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-ink-900 text-sm font-semibold text-white">3</span>
                        <h2 id="h-payment" class="text-lg font-medium">Paiement</h2>
                    </div>
                    <div class="mt-6 space-y-3">
                        @foreach ($paymentMethods as $method)
                            <label class="group flex cursor-pointer items-start gap-4 rounded-2xl border border-ink-200 p-5 transition hover:border-ink-400 has-[:checked]:border-primary-500 has-[:checked]:bg-primary-50/60 has-[:checked]:ring-1 has-[:checked]:ring-primary-500">
                                <input type="radio" name="payment_method" value="{{ $method->value }}" class="mt-1 border-ink-300 text-primary-500 focus:ring-primary-200" @checked($loop->first)>
                                <span class="flex-1">
                                    <span class="flex items-center justify-between gap-3">
                                        <span class="font-semibold text-ink-900">{{ $method->label() }}</span>
                                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-primary-700 shadow-ring"><x-icon name="cash" class="h-5 w-5" /></span>
                                    </span>
                                    <span class="mt-1 block text-sm text-ink-600">{{ $method->description() }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <p class="mt-4 flex items-center gap-2 text-xs text-ink-500"><x-icon name="shield" class="h-4 w-4" /> Aucun paiement en ligne requis : vous réglez le livreur à la réception.</p>
                </section>
            </div>

            <aside class="lg:sticky lg:top-28 lg:self-start">
                <div class="rounded-3xl bg-white p-6 shadow-soft sm:p-7">
                    <h2 class="text-lg font-medium">Votre commande</h2>
                    <ul class="mt-5 space-y-4 border-b border-ink-100 pb-5">
                        @foreach ($summary->lines as $line)
                            <li class="flex items-center gap-4">
                                <div class="relative shrink-0">
                                    <img src="{{ $line->product->imageUrl() }}" alt="" class="h-20 w-16 rounded-xl bg-cream-200 object-cover">
                                    <span class="absolute -right-2 -top-2 flex h-5 min-w-5 items-center justify-center rounded-full bg-ink-900 px-1 text-2xs font-semibold text-white">{{ $line->quantity }}</span>
                                </div>
                                <div class="min-w-0 flex-1 text-sm">
                                    <p class="font-medium leading-snug text-ink-900">{{ $line->product->name }}</p>
                                    <p class="mt-0.5 text-ink-500">Taille {{ $line->size }}</p>
                                </div>
                                <p class="text-sm font-medium tabular-nums text-ink-900">{{ format_mad($line->total()) }}</p>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-5">@include('partials.cart-totals')</div>
                    <x-button variant="primary" size="lg" class="mt-6 w-full" ::disabled="submitting" icon="lock">
                        <span x-show="!submitting">Confirmer la commande</span>
                        <span x-show="submitting" x-cloak>Validation…</span>
                    </x-button>
                    <p class="mt-4 text-center text-xs leading-relaxed text-ink-500">En validant, vous acceptez nos <a href="{{ route('pages.terms') }}" class="link" target="_blank">conditions générales de vente</a>.</p>
                </div>
            </aside>
        </form>
    </div>
</x-app-layout>
