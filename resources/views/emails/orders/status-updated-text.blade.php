Bonjour {{ $order->customer_name }},

Le statut de votre commande {{ $order->number }} est désormais : {{ $order->status->label() }}.
{{ $order->status->description() }}

Total : {{ format_mad($order->total) }}
Suivi : {{ $trackingUrl }}

{{ config('shop.name') }}
