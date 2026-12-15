@php
    $faq = [
        'Commandes & paiement' => [
            'Comment passer commande ?' => 'Choisissez vos articles et votre taille, ajoutez-les au panier puis validez vos coordonnées. Aucun compte n\'est nécessaire. Nous vous appelons ensuite pour confirmer la commande.',
            'Quels sont les moyens de paiement ?' => 'Le paiement se fait à la livraison, en espèces, directement au livreur.',
            'Puis-je modifier ou annuler ma commande ?' => 'Oui, tant qu\'elle n\'est pas expédiée. Contactez-nous rapidement par téléphone ou WhatsApp avec votre numéro de commande.',
        ],
        'Livraison' => [
            'Livrez-vous partout au Maroc ?' => 'Oui, nous livrons dans toutes les villes du Maroc.',
            'Combien coûte la livraison ?' => 'La livraison coûte '.format_mad(config('shop.shipping_fee')).' et elle est offerte dès '.format_mad(config('shop.free_shipping_threshold')).' d\'achat.',
            'Quels sont les délais ?' => 'Comptez généralement 24 à 72 h selon votre ville après confirmation de la commande.',
            'Comment suivre ma commande ?' => 'Rendez-vous sur la page « Suivre ma commande » avec votre numéro et votre téléphone, ou cliquez sur le lien reçu par e-mail.',
        ],
        'Tailles, retours & entretien' => [
            'Comment choisir ma taille ?' => 'Nos modèles taillent normalement. Pour un effet plus ample et cocooning, prenez une taille au-dessus. Besoin d\'un conseil ? Écrivez-nous !',
            'Puis-je échanger un article ?' => 'Oui, sous 7 jours après réception, si l\'article n\'a pas été porté ni lavé et qu\'il est dans son emballage d\'origine.',
            'Comment entretenir mes pièces ?' => 'Lavage délicat à 30 °C, sur l\'envers, sans sèche-linge. Le satin se repasse à basse température.',
        ],
    ];
@endphp
<x-app-layout title="FAQ">
    <div class="container-page max-w-3xl py-12">
        <x-breadcrumbs :items="['FAQ' => null]" />
        <h1 class="mt-6 font-display text-4xl font-semibold">Questions fréquentes</h1>
        <p class="mt-3 text-sand-700">Vous ne trouvez pas votre réponse ? <a href="{{ route('contact') }}" class="link">Contactez-nous</a>.</p>
        <div class="mt-10 space-y-10">
            @foreach ($faq as $section => $items)
                <section>
                    <h2 class="mb-4 text-xl font-semibold">{{ $section }}</h2>
                    <div class="divide-y divide-sand-200 rounded-3xl bg-white shadow-soft">
                        @foreach ($items as $question => $answer)
                            <div x-data="{ open: false }">
                                <button type="button" @click="open = !open" :aria-expanded="open" class="flex w-full items-center justify-between gap-4 px-6 py-4 text-left font-medium hover:text-primary-600">
                                    {{ $question }}
                                    <x-icon name="chevron-down" class="h-5 w-5 shrink-0 transition" ::class="open && 'rotate-180'" />
                                </button>
                                <div x-show="open" x-cloak class="px-6 pb-5 text-sand-700">{{ $answer }}</div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </div>
</x-app-layout>
