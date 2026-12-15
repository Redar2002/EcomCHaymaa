<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin:16px 0;font-size:14px;">
    @foreach ($order->items as $item)
        <tr class="stack">
            <td style="padding:10px 0;border-bottom:1px solid #EDE2D4;">
                <strong>{{ $item->product_name }}</strong><br>
                <span style="color:#736C65;font-size:12px;">Taille {{ $item->size }} · Qté {{ $item->quantity }} × {{ format_mad($item->unit_price) }}</span>
            </td>
            <td align="right" style="padding:10px 0;border-bottom:1px solid #EDE2D4;white-space:nowrap;">{{ format_mad($item->line_total) }}</td>
        </tr>
    @endforeach
    <tr>
        <td style="padding:8px 0 2px;color:#736C65;">Sous-total</td>
        <td align="right" style="padding:8px 0 2px;">{{ format_mad($order->subtotal) }}</td>
    </tr>
    <tr>
        <td style="padding:2px 0;color:#736C65;">Livraison</td>
        <td align="right" style="padding:2px 0;">{{ (float) $order->shipping_fee > 0 ? format_mad($order->shipping_fee) : 'Offerte' }}</td>
    </tr>
    <tr>
        <td style="padding:8px 0;font-weight:700;font-size:16px;">Total</td>
        <td align="right" style="padding:8px 0;font-weight:700;font-size:16px;color:#171717;">{{ format_mad($order->total) }}</td>
    </tr>
</table>
