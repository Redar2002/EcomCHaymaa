@props(['light' => false, 'compact' => false])
@php $ink = $light ? 'text-cream' : 'text-ink-900'; @endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 '.$ink]) }}>
    <svg viewBox="0 0 40 40" class="h-9 w-9 shrink-0" aria-hidden="true">
        <circle cx="20" cy="20" r="19" fill="none" stroke="currentColor" stroke-width="1.2" opacity=".9"/>
        <path d="M20 4.5a15.5 15.5 0 0 1 0 31" fill="none" stroke="#1E847F" stroke-width="1.6" stroke-linecap="round"/>
        <text x="20" y="25.2" text-anchor="middle" font-family="Poppins, sans-serif" font-size="13" font-weight="600" letter-spacing=".5" fill="currentColor">BZ</text>
    </svg>
    @unless ($compact)
        <span class="flex flex-col leading-none">
            <span class="font-display text-[1.0625rem] font-semibold tracking-[0.02em]">BZ</span>
            <span class="mt-1 text-[0.625rem] font-medium uppercase tracking-[0.32em] {{ $light ? 'text-sand-300' : 'text-camel-700' }}">Homewear</span>
        </span>
    @endunless
</span>
