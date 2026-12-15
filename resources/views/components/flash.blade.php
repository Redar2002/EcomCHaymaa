<div class="space-y-3">
    @foreach (['success', 'error', 'warning', 'info'] as $type)
        @if (session($type))
            <x-alert :type="$type" dismissible>{{ session($type) }}</x-alert>
        @endif
    @endforeach
</div>
