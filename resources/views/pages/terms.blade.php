<x-app-layout title="Conditions générales de vente">
    <div class="container-page prose-cosy max-w-3xl py-12">
        <x-breadcrumbs :items="['CGV' => null]" />
        <h1 class="mb-8 mt-6 font-display text-4xl font-semibold">Conditions générales de vente</h1>
        <p class="text-sm text-sand-500">Dernière mise à jour : {{ now()->translatedFormat('F Y') }}</p>

        <h2>1. Objet</h2>
        <p>Les présentes conditions régissent les ventes réalisées sur le site BZ Homewear entre BZ Homewear ({{ config('shop.contact.address') }}) et toute personne effectuant un achat (« le client »).</p>

        <h2>2. Produits et prix</h2>
        <p>Les produits sont décrits avec la plus grande précision possible. Les prix sont indiqués en dirhams marocains (MAD), toutes taxes comprises, hors frais de livraison. Les prix peuvent être modifiés à tout moment ; le prix appliqué est celui en vigueur au moment de la validation de la commande.</p>

        <h2>3. Commande</h2>
        <p>La commande est enregistrée après validation du formulaire. Un numéro de commande (format BZ-AAAAMMJJ-XXXXX) est attribué et un e-mail récapitulatif est envoyé. BZ Homewear se réserve le droit d'appeler le client pour confirmer la commande, et d'annuler toute commande non confirmable.</p>

        <h2>4. Paiement</h2>
        <p>Le paiement s'effectue en espèces à la livraison, au moment de la remise du colis.</p>

        <h2>5. Livraison</h2>
        <p>Les livraisons sont effectuées partout au Maroc. Les frais de livraison s'élèvent à {{ format_mad(config('shop.shipping_fee')) }} et sont offerts à partir de {{ format_mad(config('shop.free_shipping_threshold')) }} d'achat. Les délais sont donnés à titre indicatif.</p>

        <h2>6. Échanges et retours</h2>
        <p>Le client dispose de 7 jours à compter de la réception pour demander un échange. Les articles doivent être retournés non portés, non lavés et dans leur emballage d'origine. Pour des raisons d'hygiène, les chaussettes et accessoires portés près du visage ne sont ni repris ni échangés une fois déballés.</p>

        <h2>7. Données personnelles</h2>
        <p>Les informations collectées sont utilisées uniquement pour le traitement des commandes et la relation client, conformément à la loi 09-08 relative à la protection des personnes physiques à l'égard du traitement des données à caractère personnel. Vous pouvez demander l'accès, la rectification ou la suppression de vos données en nous contactant.</p>

        <h2>8. Contact</h2>
        <p>Téléphone / WhatsApp : {{ config('shop.contact.phone') }} — E-mail : {{ config('shop.contact.email') }} — Instagram : {{ '@'.config('shop.contact.instagram') }}.</p>
    </div>
</x-app-layout>
