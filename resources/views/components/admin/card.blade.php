@props(['title' => null, 'padding' => true])
<section {{ $attributes->merge(['class' => 'rounded-3xl bg-white shadow-soft']) }}>
    @if ($title || isset($actions))
        <header class="flex items-center justify-between gap-3 border-b border-sand-200 px-6 py-4">
            <h2 class="text-base font-semibold">{{ $title }}</h2>
            {{ $actions ?? '' }}
        </header>
    @endif
    <div class="{{ $padding ? 'p-6' : '' }}">{{ $slot }}</div>
</section>
