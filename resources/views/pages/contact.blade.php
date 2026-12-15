<x-app-layout title="Contact">
    <div class="container-page py-12 sm:py-16">
                <div class="grid gap-12 lg:grid-cols-[1fr_1.3fr] lg:gap-16">
            <div>
                <x-breadcrumbs :items="['Contact' => null]" />
                <p class="eyebrow mt-6">Contact</p><h1 class="display-title mt-3">Une question ? Parlons-en !</h1>
                <p class="lead mt-4">Taille, livraison, échange… notre équipe vous répond avec plaisir, généralement sous 24 h (jours ouvrés).</p>
                <ul class="mt-8 space-y-4">
                    <li class="flex items-center gap-4"><span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-ink-700 shadow-ring"><x-icon name="phone" class="h-5 w-5" /></span><div><p class="text-sm text-ink-500">Téléphone</p><p class="font-medium text-ink-900">{{ config('shop.contact.phone') }}</p></div></li>
                    <li class="flex items-center gap-4"><span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-ink-700 shadow-ring"><x-icon name="whatsapp" class="h-5 w-5" /></span><div><p class="text-sm text-ink-500">WhatsApp</p><p class="font-medium text-ink-900">{{ config('shop.contact.whatsapp') }}</p></div></li>
                    <li class="flex items-center gap-4"><span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-ink-700 shadow-ring"><x-icon name="instagram" class="h-5 w-5" /></span><div><p class="text-sm text-ink-500">Instagram</p><a href="{{ config('shop.contact.instagram_url') }}" target="_blank" rel="noopener" class="font-medium text-ink-900 hover:text-primary-700">{{ '@'.config('shop.contact.instagram') }}</a></div></li>
                    <li class="flex items-center gap-4"><span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white text-ink-700 shadow-ring"><x-icon name="map-pin" class="h-5 w-5" /></span><div><p class="text-sm text-ink-500">Adresse</p><p class="font-medium text-ink-900">{{ config('shop.contact.address') }}</p></div></li>
                </ul>
            </div>
            <form method="POST" action="{{ route('contact.store') }}" class="space-y-5 rounded-3xl bg-white p-6 shadow-soft sm:p-10">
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
                <x-button variant="primary" size="lg" class="w-full sm:w-auto" icon="mail">Envoyer le message</x-button>
            </form>
        </div>
    </div>
</x-app-layout>
