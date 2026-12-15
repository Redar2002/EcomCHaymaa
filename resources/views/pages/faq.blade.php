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
    <div class="container-page max-w-3xl py-12 sm:py-16">
        <x-breadcrumbs :items="['FAQ' => null]" />
        <p class="eyebrow mt-8">Aide</p><h1 class="display-title mt-3">Questions fréquentes</h1>
        <p class="lead mt-4">Vous ne trouvez pas votre réponse ? <a href="{{ route('contact') }}" class="link">Contactez-nous</a>.</p>
        <div class="mt-10 space-y-10">
            @foreach ($faq as $section => $items)
                <section>
                    <h2 class="eyebrow mb-4 text-ink-500">{{ $section }}</h2>
                    <div class="divide-y divide-ink-100 rounded-3xl bg-white shadow-soft">
                        @foreach ($items as $question => $answer)
                            <details class="group">
                                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-6 py-5 font-medium text-ink-900 transition hover:text-primary-700 [&::-webkit-details-marker]:hidden">
                                    {{ $question }}
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-cream-100 transition group-open:rotate-45"><x-icon name="plus" class="h-4 w-4" /></span>
                                </summary>
                                <p class="px-6 pb-6 pr-16 leading-relaxed text-ink-600">{{ $answer }}</p>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    </div>
</x-app-layout>
