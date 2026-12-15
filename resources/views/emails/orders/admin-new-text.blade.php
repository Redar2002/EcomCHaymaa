Nouvelle commande {{ $order->number }}

Client : {{ $order->customer_name }}
Téléphone : {{ \App\Support\Phone::format($order->phone) }}
E-mail : {{ $order->email }}
Adresse : {{ $order->address }}, {{ $order->city }}

@foreach ($order->items as $item)
- {{ $item->product_name }} ({{ $item->size }}) x{{ $item->quantity }} : {{ format_mad($item->line_total) }}
@endforeach
Total : {{ format_mad($order->total) }}

{{ route('admin.orders.show', $order) }}
