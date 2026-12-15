{{--
    Logo BZ Homewear : médaillon (image config('shop.logo')) + mot-symbole.
    - size    : sm | md | lg | xl (taille du médaillon)
    - light   : version sur fond sombre (footer, administration)
    - compact : médaillon seul
    Pour remplacer le logo : déposer le fichier dans public/ et définir SHOP_LOGO dans .env
    (idéalement un PNG/WebP carré d'au moins 512 px, ou un SVG).
--}}
@props(['light' => false, 'compact' => false, 'size' => 'md'])
@php
    $badge = [
        'sm' => 'h-9 w-9',
        'md' => 'h-11 w-11',
        'lg' => 'h-14 w-14',
        'xl' => 'h-20 w-20',
    ][$size] ?? 'h-11 w-11';
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    <img src="{{ asset(config('shop.logo')) }}" alt="" width="150" height="150" decoding="async"
         class="{{ $badge }} shrink-0 rounded-full object-cover shadow-[0_1px_2px_rgba(23,23,23,.08)] ring-1 transition-[width,height] duration-300 ease-soft {{ $light ? 'ring-white/15' : 'ring-camel-300/50' }}">
    @if ($compact)
        <span class="sr-only">B&amp;Z Homewear</span>
    @else
        <span class="flex flex-col leading-none">
            <span class="font-display text-[1.125rem] font-semibold tracking-[0.12em] {{ $light ? 'text-white' : 'text-ink-900' }}">B&amp;Z</span>
            <span class="mt-1.5 text-[0.625rem] font-medium uppercase tracking-[0.34em] {{ $light ? 'text-sand-300' : 'text-camel-700' }}">Homewear</span>
        </span>
    @endif
</span>
