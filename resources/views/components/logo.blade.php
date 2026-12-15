@props(['light' => false])
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2']) }}>
    <span class="flex h-9 w-9 items-center justify-center rounded-2xl bg-brand-gradient font-display text-sm font-bold text-white shadow-soft">BZ</span>
    <span class="font-display text-lg font-semibold tracking-tight {{ $light ? 'text-white' : 'text-sand-900' }}">BZ <span class="{{ $light ? 'text-rose-200' : 'text-primary-500' }}">Homewear</span></span>
</span>
