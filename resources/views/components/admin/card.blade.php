@props(['title' => null, 'padding' => true])
<section {{ $attributes->merge(['class' => 'rounded-2xl bg-white shadow-ring']) }}>
    @if ($title || isset($actions))
        <header class="flex items-center justify-between gap-3 border-b border-ink-100 px-6 py-4">
            <h2 class="text-[0.95rem] font-semibold text-ink-900">{{ $title }}</h2>
            {{ $actions ?? '' }}
        </header>
    @endif
    <div class="{{ $padding ? 'p-6' : '' }}">{{ $slot }}</div>
</section>
