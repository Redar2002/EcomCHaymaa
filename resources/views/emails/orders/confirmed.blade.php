<x-mail-layout :title="'Commande '.$order->number" :preheader="'Merci ! Votre commande '.$order->number.' est bien enregistrée.'">
    <h1 style="font-family:Poppins,Helvetica,Arial,sans-serif;font-size:22px;margin:0 0 12px;">Merci {{ $order->customer_name }} !</h1>
    <p style="margin:0 0 12px;line-height:1.6;">Votre commande <strong>{{ $order->number }}</strong> est bien enregistrée. Notre équipe vous contactera par téléphone pour la confirmer avant l'expédition.</p>

    @include('emails.partials.order-items')

    <p style="margin:0 0 4px;font-size:14px;"><strong>Paiement :</strong> {{ $order->payment_method->label() }}</p>
    <p style="margin:0 0 4px;font-size:14px;"><strong>Livraison :</strong> {{ $order->address }}, {{ $order->city }}</p>
    <p style="margin:0;font-size:14px;"><strong>Téléphone :</strong> {{ \App\Support\Phone::format($order->phone) }}</p>

    @include('emails.partials.button', ['url' => $trackingUrl, 'label' => 'Suivre ma commande'])

    <p style="margin:0;font-size:13px;color:#8a6f60;line-height:1.6;">Une question ? Répondez simplement à cet e-mail ou écrivez-nous sur WhatsApp ({{ config('shop.contact.whatsapp') }}).</p>
</x-mail-layout>
