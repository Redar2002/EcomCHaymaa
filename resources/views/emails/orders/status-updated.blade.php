<x-mail-layout :title="'Commande '.$order->number" :preheader="'Votre commande est désormais : '.$order->status->label()">
    <h1 style="font-family:Poppins,Helvetica,Arial,sans-serif;font-size:22px;margin:0 0 12px;">Bonjour {{ $order->customer_name }},</h1>
    <p style="margin:0 0 12px;line-height:1.6;">Le statut de votre commande <strong>{{ $order->number }}</strong> a évolué :</p>
    <p style="display:inline-block;margin:0 0 12px;padding:6px 14px;border-radius:999px;background:#EEF7F6;color:#165F5B;font-weight:600;">{{ $order->status->label() }}</p>
    <p style="margin:0 0 12px;line-height:1.6;">{{ $order->status->description() }}</p>

    @include('emails.partials.button', ['url' => $trackingUrl, 'label' => 'Voir le suivi'])

    @include('emails.partials.order-items')
</x-mail-layout>
