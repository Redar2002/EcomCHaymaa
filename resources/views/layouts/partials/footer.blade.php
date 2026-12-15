<footer class="mt-20 bg-sand-900 text-sand-200">
    <div class="container-page grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <x-logo light />
            <p class="mt-4 text-sm leading-relaxed text-sand-300">Homewear et loungewear doux pour toute la famille. Le confort à la maison, livré partout au Maroc.</p>
            <a href="{{ config('shop.contact.instagram_url') }}" target="_blank" rel="noopener" class="mt-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm hover:bg-white/20">
                <x-icon name="instagram" class="h-4 w-4" /> {{ '@'.config('shop.contact.instagram') }}
            </a>
        </div>
        <div>
            <h3 class="font-display text-sm font-semibold uppercase tracking-wider text-white">Boutique</h3>
            <ul class="mt-4 space-y-2 text-sm">
                @foreach (\App\Enums\Segment::cases() as $segment)
                    <li><a href="{{ route('shop.index', ['segment' => $segment->value]) }}" class="hover:text-white">{{ $segment->label() }}</a></li>
                @endforeach
                <li><a href="{{ route('shop.index', ['promo' => 1]) }}" class="hover:text-white">Promotions</a></li>
                <li><a href="{{ route('shop.index', ['tri' => 'nouveautes']) }}" class="hover:text-white">Nouveautés</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-display text-sm font-semibold uppercase tracking-wider text-white">Aide</h3>
            <ul class="mt-4 space-y-2 text-sm">
                <li><a href="{{ route('tracking.index') }}" class="hover:text-white">Suivre ma commande</a></li>
                <li><a href="{{ route('pages.faq') }}" class="hover:text-white">FAQ</a></li>
                <li><a href="{{ route('contact') }}" class="hover:text-white">Contact</a></li>
                <li><a href="{{ route('pages.about') }}" class="hover:text-white">À propos</a></li>
                <li><a href="{{ route('pages.terms') }}" class="hover:text-white">Conditions générales de vente</a></li>
            </ul>
        </div>
        <div>
            <h3 class="font-display text-sm font-semibold uppercase tracking-wider text-white">Nous contacter</h3>
            <ul class="mt-4 space-y-2 text-sm">
                <li class="flex items-center gap-2"><x-icon name="phone" class="h-4 w-4" /> {{ config('shop.contact.phone') }}</li>
                <li class="flex items-center gap-2"><x-icon name="whatsapp" class="h-4 w-4" /> WhatsApp : {{ config('shop.contact.whatsapp') }}</li>
                <li class="flex items-center gap-2"><x-icon name="mail" class="h-4 w-4" /> {{ config('shop.contact.email') }}</li>
                <li class="flex items-center gap-2"><x-icon name="map-pin" class="h-4 w-4" /> {{ config('shop.contact.address') }}</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="container-page flex flex-col items-center justify-between gap-2 py-5 text-xs text-sand-400 sm:flex-row">
            <p>© {{ date('Y') }} BZ Homewear. Tous droits réservés.</p>
            <p>Prix en dirhams (MAD) TTC · Paiement à la livraison</p>
        </div>
    </div>
</footer>
