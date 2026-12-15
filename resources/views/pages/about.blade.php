<x-app-layout title="À propos">
    <section class="bg-gradient-to-br from-primary-50 via-sand-100 to-rose-100">
        <div class="container-page max-w-3xl py-16 text-center">
            <x-breadcrumbs :items="['À propos' => null]" class="flex justify-center" />
            <h1 class="mt-6 font-display text-4xl font-semibold">Le confort, notre fil conducteur</h1>
            <p class="mt-4 text-lg text-sand-700">BZ Homewear est née d'une envie simple : se sentir bien chez soi, dans des vêtements aussi doux que beaux.</p>
        </div>
    </section>
    <div class="container-page prose-cosy max-w-3xl py-12">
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
            <x-button :href="route('shop.index')" variant="gradient">Découvrir la collection</x-button>
            <x-button :href="config('shop.contact.instagram_url')" variant="secondary" target="_blank" rel="noopener">Suivre @bz.homewear</x-button>
        </div>
    </div>
</x-app-layout>
