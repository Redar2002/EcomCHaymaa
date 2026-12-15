Merci {{ $order->customer_name }} !

Votre commande {{ $order->number }} est bien enregistrée. Notre équipe vous contactera par téléphone pour la confirmer avant l'expédition.

@foreach ($order->items as $item)
- {{ $item->product_name }} (taille {{ $item->size }}) x{{ $item->quantity }} : {{ format_mad($item->line_total) }}
@endforeach

Sous-total : {{ format_mad($order->subtotal) }}
Livraison : {{ (float) $order->shipping_fee > 0 ? format_mad($order->shipping_fee) : 'Offerte' }}
Total : {{ format_mad($order->total) }}

Paiement : {{ $order->payment_method->label() }}
Livraison : {{ $order->address }}, {{ $order->city }}

Suivre ma commande : {{ $trackingUrl }}

{{ config('shop.name') }} — Instagram {{ '@'.config('shop.contact.instagram') }}
