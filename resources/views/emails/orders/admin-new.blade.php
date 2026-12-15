<x-mail-layout :title="'Nouvelle commande '.$order->number">
    <h1 style="font-family:Poppins,Helvetica,Arial,sans-serif;font-size:22px;margin:0 0 12px;">Nouvelle commande {{ $order->number }}</h1>
    <p style="margin:0 0 4px;"><strong>Client :</strong> {{ $order->customer_name }}</p>
    <p style="margin:0 0 4px;"><strong>Téléphone :</strong> {{ \App\Support\Phone::format($order->phone) }}</p>
    <p style="margin:0 0 4px;"><strong>E-mail :</strong> {{ $order->email }}</p>
    <p style="margin:0 0 4px;"><strong>Adresse :</strong> {{ $order->address }}, {{ $order->city }}</p>
    @if ($order->notes)
        <p style="margin:0 0 4px;"><strong>Note :</strong> {{ $order->notes }}</p>
    @endif
    @include('emails.partials.order-items')
    @include('emails.partials.button', ['url' => route('admin.orders.show', $order), 'label' => 'Ouvrir dans l\'administration'])
</x-mail-layout>
