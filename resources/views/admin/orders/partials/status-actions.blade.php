{{--
    Boutons d'action sur le statut d'une commande (un clic = une étape).
    $order   : la commande
    $compact : version courte pour la liste (le client est prévenu par e-mail)
--}}
@php
    use App\Enums\OrderStatus;
    $compact = $compact ?? false;
    $actions = [
        OrderStatus::Confirmed->value => ['Confirmer', 'Confirmer la commande', 'check'],
        OrderStatus::Shipped->value => ['Expédier', 'Marquer comme expédiée', 'truck'],
        OrderStatus::Delivered->value => ['Livrée', 'Marquer comme livrée', 'check-circle'],
    ];
    $next = collect($order->status->allowedTransitions())->reject(fn ($s) => $s === OrderStatus::Cancelled);
    $canCancel = $order->status->canTransitionTo(OrderStatus::Cancelled);
@endphp
@if ($next->isNotEmpty() || $canCancel)
    <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="{{ $compact ? 'relative z-10 flex items-center justify-end gap-1.5' : 'space-y-3' }}">
        @csrf @method('PATCH')
        @if ($compact)
            <input type="hidden" name="notify_customer" value="1">
        @endif

        @foreach ($next as $status)
            @php [$short, $long, $icon] = $actions[$status->value] ?? [$status->label(), $status->label(), 'check']; @endphp
            <button type="submit" name="status" value="{{ $status->value }}"
                    class="btn btn-primary {{ $compact ? 'btn-sm' : 'btn-lg w-full' }}">
                <x-icon :name="$icon" class="h-4 w-4" /> {{ $compact ? $short : $long }}
            </button>
        @endforeach

        @if ($canCancel)
            <button type="submit" name="status" value="{{ OrderStatus::Cancelled->value }}"
                    onclick="return confirm('Annuler la commande {{ $order->number }} ? Les articles seront remis en stock.')"
                    class="btn {{ $compact ? 'btn-sm btn-ghost px-2.5 text-red-700 hover:bg-red-50 hover:text-red-800' : 'btn-md w-full border border-red-200 text-red-700 hover:bg-red-50' }}"
                    @if ($compact) title="Annuler la commande" aria-label="Annuler la commande {{ $order->number }}" @endif>
                <x-icon name="x" class="h-4 w-4" />@unless ($compact) Annuler la commande @endunless
            </button>
        @endif

        @unless ($compact)
            <label class="flex items-center gap-2 pt-1 text-sm text-ink-700">
                <input type="checkbox" name="notify_customer" value="1" checked class="rounded border-ink-300 text-primary-500 focus:ring-primary-200">
                Prévenir le client par e-mail
            </label>
            <p class="text-xs text-ink-500">L'annulation remet automatiquement les articles en stock.</p>
        @endunless
    </form>
@elseif (! $compact)
    <p class="text-sm text-ink-500">Cette commande est {{ mb_strtolower($order->status->label()) }} : aucune autre action n'est possible.</p>
@endif
