<x-app-layout title="À propos">
    <section class="border-b border-ink-100 bg-cream-200/60">
        <div class="container-page grid items-center gap-10 py-14 sm:py-20 lg:grid-cols-2 lg:gap-16">
            <div>
                <x-breadcrumbs :items="['À propos' => null]" />
                <p class="eyebrow mt-8">Notre maison</p>
                <h1 class="display-title mt-3">Le confort, notre fil conducteur</h1>
                <p class="lead mt-5">BZ Homewear est née d'une envie simple : se sentir bien chez soi, dans des vêtements aussi doux que beaux.</p>
            </div>
            <div class="overflow-hidden rounded-t-[12rem] rounded-b-3xl bg-sand-100">
                <img src="{{ asset(config('shop.hero_image')) }}" alt="Un intérieur chaleureux : fauteuil, plaid et pyjamas pliés" class="aspect-[5/4] w-full object-cover">
            </div>
        </div>
    </section>
    <div class="container-page prose-cosy max-w-3xl py-14 sm:py-20">
        <h2>Notre histoire</h2>
        <p>Tout a commencé sur Instagram (@bz.homewear), avec quelques pyjamas en satin partagés entre amies. Très vite, la communauté s'est agrandie et nous avons voulu proposer une collection complète de homewear pour toute la famille : femmes, hommes et enfants.</p>
        <h2>Nos engagements</h2>
        <ul>
            <li><strong>Des matières choisies</strong> : coton respirant, satin fluide, velours moelleux, viscose légère et polaire ultra-douce.</li>
            <li><strong>Des prix justes</strong>, affichés en dirhams, sans surprise.</li>
            <li><strong>Un service proche de vous</strong> : nous confirmons chaque commande par téléphone et livrons partout au Maroc.</li>
            <li><strong>Le paiement à la livraison</strong>, pour commander en toute confiance.</li>
        </ul>
        <h2>Nous rendre visite</h2>
        <p>{{ config('shop.contact.address') }} — Téléphone / WhatsApp : {{ config('shop.contact.phone') }}.</p>
        <div class="mt-8 flex flex-wrap gap-3">
            <x-button :href="route('shop.index')" variant="primary">Découvrir la collection</x-button>
            <x-button :href="config('shop.contact.instagram_url')" variant="outline" target="_blank" rel="noopener">Suivre @bz.homewear</x-button>
        </div>
    </div>
</x-app-layout>
