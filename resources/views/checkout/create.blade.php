@php
    $oldCity = old('city', '');
    $isOther = old('city') === '__other' || ($oldCity !== '' && ! in_array($oldCity, $cities, true));
@endphp
<x-app-layout title="Commande">
    <div class="container-page py-8">
        <x-breadcrumbs :items="['Panier' => route('cart.index'), 'Commande' => null]" />
        <h1 class="mt-4 font-display text-3xl font-semibold sm:text-4xl">Finaliser ma commande</h1>

        <form method="POST" action="{{ route('checkout.store') }}" class="mt-8 grid gap-8 lg:grid-cols-[1fr_400px]" x-data="{ submitting: false }" @submit="submitting = true">
            @csrf
            <div class="space-y-6">
                @if ($errors->any())
                    <x-alert type="error">Merci de corriger les champs indiqués ci-dessous.</x-alert>
                @endif

                <section class="rounded-3xl bg-white p-6 shadow-soft">
                    <h2 class="text-lg font-semibold">Vos coordonnées</h2>
                    @guest
                        <p class="mt-1 text-sm text-sand-600">Déjà cliente ou client ? <a href="{{ route('login') }}" class="link">Connectez-vous</a> pour retrouver vos commandes.</p>
                    @endguest
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <x-input name="customer_name" label="Nom complet" :value="$user?->name" required autocomplete="name" class="sm:col-span-2" />
                        <x-input name="phone" type="tel" label="Téléphone" :value="$user?->phone" required autocomplete="tel" placeholder="06 12 34 56 78" hint="Nous vous appelons pour confirmer la commande." />
                        <x-input name="email" type="email" label="E-mail" :value="$user?->email" required autocomplete="email" hint="Pour recevoir la confirmation et le suivi." />
                    </div>
                </section>

                <section class="rounded-3xl bg-white p-6 shadow-soft" x-data="{ other: @js($isOther) }">
                    <h2 class="text-lg font-semibold">Adresse de livraison</h2>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="f_city" class="form-label">Ville <span class="text-primary-500">*</span></label>
                            <select id="f_city" name="city" class="form-control {{ $errors->has('city') ? 'border-red-400' : '' }}" @change="other = $event.target.value === '__other'" required>
                                <option value="">Choisissez votre ville</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city }}" @selected(! $isOther && $oldCity === $city)>{{ $city }}</option>
                                @endforeach
                                <option value="__other" @selected($isOther)>Autre ville…</option>
                            </select>
                            @error('city')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div x-show="other" x-cloak>
                            <label for="f_city_other" class="form-label">Précisez la ville</label>
                            <input id="f_city_other" name="city_other" type="text" value="{{ old('city_other', $isOther && $oldCity !== '__other' ? $oldCity : '') }}" class="form-control" :required="other" maxlength="100">
                        </div>
                        <x-textarea name="address" label="Adresse complète" rows="3" required placeholder="N°, rue, quartier, repères…" class="sm:col-span-2" />
                        <x-textarea name="notes" label="Note pour la livraison (facultatif)" rows="2" class="sm:col-span-2" />
                    </div>
                </section>

                <section class="rounded-3xl bg-white p-6 shadow-soft">
                    <h2 class="text-lg font-semibold">Paiement</h2>
                    <div class="mt-4 space-y-3">
                        @foreach ($paymentMethods as $method)
                            <label class="flex cursor-pointer items-start gap-3 rounded-2xl border-2 border-primary-500 bg-primary-50/50 p-4">
                                <input type="radio" name="payment_method" value="{{ $method->value }}" class="mt-1 text-primary-500 focus:ring-primary-300" @checked($loop->first)>
                                <span>
                                    <span class="flex items-center gap-2 font-semibold"><x-icon name="cash" class="h-5 w-5 text-primary-600" /> {{ $method->label() }}</span>
                                    <span class="mt-1 block text-sm text-sand-600">{{ $method->description() }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </section>
            </div>

            <aside class="lg:sticky lg:top-24 lg:self-start">
                <div class="rounded-3xl bg-white p-6 shadow-soft">
                    <h2 class="mb-4 text-lg font-semibold">Votre commande</h2>
                    <ul class="mb-5 space-y-3">
                        @foreach ($summary->lines as $line)
                            <li class="flex items-center gap-3">
                                <div class="relative">
                                    <img src="{{ $line->product->imageUrl() }}" alt="" class="h-16 w-14 rounded-xl object-cover">
                                    <span class="absolute -right-2 -top-2 flex h-5 min-w-5 items-center justify-center rounded-full bg-sand-800 px-1 text-[11px] font-bold text-white">{{ $line->quantity }}</span>
                                </div>
                                <div class="flex-1 text-sm">
                                    <p class="font-medium leading-tight">{{ $line->product->name }}</p>
                                    <p class="text-sand-600">Taille {{ $line->size }}</p>
                                </div>
                                <p class="text-sm font-medium">{{ format_mad($line->total()) }}</p>
                            </li>
                        @endforeach
                    </ul>
                    @include('partials.cart-totals')
                    <x-button variant="gradient" size="lg" class="mt-6 w-full" ::disabled="submitting">
                        <span x-show="!submitting">Confirmer la commande</span>
                        <span x-show="submitting" x-cloak>Validation…</span>
                    </x-button>
                    <p class="mt-3 text-center text-xs text-sand-600">En validant, vous acceptez nos <a href="{{ route('pages.terms') }}" class="link" target="_blank">conditions générales de vente</a>.</p>
                </div>
            </aside>
        </form>
    </div>
</x-app-layout>
