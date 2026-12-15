@props(['href', 'active' => false, 'icon', 'count' => null])
<a href="{{ $href }}" @if ($active) aria-current="page" @endif
   {{ $attributes->merge(['class' => 'group relative flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium transition '.($active ? 'bg-white/[0.08] text-white' : 'text-ink-300 hover:bg-white/5 hover:text-white')]) }}>
    @if ($active)<span class="absolute -left-4 top-1/2 h-6 w-1 -translate-y-1/2 rounded-r-full bg-primary-400" aria-hidden="true"></span>@endif
    <x-icon :name="$icon" class="h-[1.125rem] w-[1.125rem] {{ $active ? 'text-primary-300' : 'text-ink-400 group-hover:text-ink-200' }}" />
    <span class="flex-1">{{ $slot }}</span>
    @if ($count)
        <span class="rounded-full bg-sand-300 px-2 py-0.5 text-2xs font-semibold text-ink-900">{{ $count }}</span>
    @endif
</a>
