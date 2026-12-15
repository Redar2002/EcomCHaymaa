<footer class="mt-auto bg-ink-900 text-cream/80">
    {{-- Réassurance (déjà présente sur l'accueil) --}}
    @unless (request()->routeIs('home'))
    <div class="border-b border-white/10">
        <div class="container-page grid grid-cols-2 gap-6 py-10 lg:grid-cols-4">
            @foreach ([
                ['truck', 'Livraison partout au Maroc', 'Offerte dès '.format_mad(config('shop.free_shipping_threshold'))],
                ['cash', 'Paiement à la livraison', 'En espèces, à réception'],
                ['return', 'Échange sous 7 jours', 'Simple et sans stress'],
                ['chat', 'Conseil personnalisé', 'Par téléphone ou WhatsApp'],
            ] as [$icon, $title, $text])
                <div class="flex items-start gap-3">
                    <x-icon :name="$icon" class="mt-0.5 h-5 w-5 shrink-0 text-sand-300" />
                    <div>
                        <p class="text-sm font-medium text-cream">{{ $title }}</p>
                        <p class="mt-0.5 text-xs text-cream/60">{{ $text }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endunless

    <div class="container-page grid gap-12 py-14 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1.2fr]">
        <div>
            <x-logo light />
            <p class="mt-5 max-w-xs text-sm leading-relaxed text-cream/60">Homewear et loungewear en matières douces pour toute la famille. Le confort à la maison, avec élégance.</p>
            <a href="{{ config('shop.contact.instagram_url') }}" target="_blank" rel="noopener" class="mt-6 inline-flex items-center gap-2 rounded-full border border-white/15 px-4 py-2 text-sm text-cream transition hover:border-sand-300 hover:text-sand-300">
                <x-icon name="instagram" class="h-4 w-4" /> {{ '@'.config('shop.contact.instagram') }}
            </a>
        </div>
        <div>
            <h2 class="eyebrow !text-sand-300">Boutique</h2>
            <ul class="mt-5 space-y-3 text-sm">
                @foreach (\App\Enums\Segment::cases() as $segment)
                    <li><a href="{{ route('shop.index', ['segment' => $segment->value]) }}" class="transition hover:text-cream">{{ $segment->label() }}</a></li>
                @endforeach
                <li><a href="{{ route('shop.index', ['promo' => 1]) }}" class="transition hover:text-cream">Promotions</a></li>
                <li><a href="{{ route('shop.index') }}" class="transition hover:text-cream">Nouveautés</a></li>
            </ul>
        </div>
        <div>
            <h2 class="eyebrow !text-sand-300">Aide</h2>
            <ul class="mt-5 space-y-3 text-sm">
                <li><a href="{{ route('tracking.index') }}" class="transition hover:text-cream">Suivre ma commande</a></li>
                <li><a href="{{ route('pages.faq') }}" class="transition hover:text-cream">FAQ</a></li>
                <li><a href="{{ route('contact') }}" class="transition hover:text-cream">Contact</a></li>
                <li><a href="{{ route('pages.about') }}" class="transition hover:text-cream">À propos</a></li>
                <li><a href="{{ route('pages.terms') }}" class="transition hover:text-cream">Conditions générales de vente</a></li>
            </ul>
        </div>
        <div>
            <h2 class="eyebrow !text-sand-300">Nous contacter</h2>
            <ul class="mt-5 space-y-3 text-sm">
                <li class="flex items-center gap-3"><x-icon name="phone" class="h-4 w-4 text-cream/50" /> {{ config('shop.contact.phone') }}</li>
                <li class="flex items-center gap-3"><x-icon name="whatsapp" class="h-4 w-4 text-cream/50" /> WhatsApp : {{ config('shop.contact.whatsapp') }}</li>
                <li class="flex items-center gap-3"><x-icon name="mail" class="h-4 w-4 text-cream/50" /> {{ config('shop.contact.email') }}</li>
                <li class="flex items-start gap-3"><x-icon name="map-pin" class="mt-0.5 h-4 w-4 text-cream/50" /> {{ config('shop.contact.address') }}</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="container-page flex flex-col items-center justify-between gap-2 py-6 text-xs text-cream/50 sm:flex-row">
            <p>© {{ date('Y') }} B&amp;Z Homewear. Tous droits réservés.</p>
            <p>Prix en dirhams (MAD) TTC · Paiement à la livraison</p>
        </div>
    </div>
</footer>
