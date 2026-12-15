<x-app-layout title="Contact">
    <div class="container-page py-12">
        <x-breadcrumbs :items="['Contact' => null]" />
        <div class="mt-6 grid gap-10 lg:grid-cols-[1fr_1.3fr]">
            <div>
                <h1 class="font-display text-4xl font-semibold">Une question ? Parlons-en !</h1>
                <p class="mt-4 text-sand-700">Taille, livraison, échange… notre équipe vous répond avec plaisir, généralement sous 24 h (jours ouvrés).</p>
                <ul class="mt-8 space-y-4">
                    <li class="flex items-center gap-4"><span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-primary-50 text-primary-600"><x-icon name="phone" /></span><div><p class="text-sm text-sand-600">Téléphone</p><p class="font-semibold">{{ config('shop.contact.phone') }}</p></div></li>
                    <li class="flex items-center gap-4"><span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600"><x-icon name="whatsapp" /></span><div><p class="text-sm text-sand-600">WhatsApp</p><p class="font-semibold">{{ config('shop.contact.whatsapp') }}</p></div></li>
                    <li class="flex items-center gap-4"><span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-50 text-rose-500"><x-icon name="instagram" /></span><div><p class="text-sm text-sand-600">Instagram</p><a href="{{ config('shop.contact.instagram_url') }}" target="_blank" rel="noopener" class="font-semibold hover:text-primary-600">{{ '@'.config('shop.contact.instagram') }}</a></div></li>
                    <li class="flex items-center gap-4"><span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sand-200 text-sand-700"><x-icon name="map-pin" /></span><div><p class="text-sm text-sand-600">Adresse</p><p class="font-semibold">{{ config('shop.contact.address') }}</p></div></li>
                </ul>
            </div>
            <form method="POST" action="{{ route('contact.store') }}" class="space-y-5 rounded-4xl bg-white p-6 shadow-soft sm:p-8">
                @csrf
                <x-flash />
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-input name="name" label="Nom" required autocomplete="name" />
                    <x-input name="email" type="email" label="E-mail" required autocomplete="email" />
                    <x-input name="phone" type="tel" label="Téléphone (facultatif)" autocomplete="tel" placeholder="06 12 34 56 78" />
                    <x-input name="subject" label="Sujet" required />
                </div>
                <x-textarea name="message" label="Message" rows="6" required />
                {{-- Anti-spam : champ invisible + jeton horodaté --}}
                <div class="hidden" aria-hidden="true">
                    <label for="website">Ne pas remplir</label>
                    <input id="website" type="text" name="website" tabindex="-1" autocomplete="off">
                </div>
                <input type="hidden" name="form_token" value="{{ $formToken }}">
                <x-button variant="gradient" size="lg" class="w-full sm:w-auto" icon="mail">Envoyer le message</x-button>
            </form>
        </div>
    </div>
</x-app-layout>
