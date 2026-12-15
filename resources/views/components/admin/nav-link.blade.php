@props(['href', 'active' => false, 'icon', 'count' => null])
<a href="{{ $href }}" @if ($active) aria-current="page" @endif
   class="flex items-center gap-3 rounded-2xl px-4 py-2.5 text-sm font-medium transition {{ $active ? 'bg-white/15 text-white' : 'text-sand-300 hover:bg-white/10 hover:text-white' }}">
    <x-icon :name="$icon" class="h-5 w-5" />
    <span class="flex-1">{{ $slot }}</span>
    @if ($count)
        <span class="rounded-full bg-primary-500 px-2 py-0.5 text-xs font-bold text-white">{{ $count }}</span>
    @endif
</a>
