{{-- Titre de section : $eyebrow, $title, $text (optionnel), $link / $linkLabel (optionnels) --}}
<div data-reveal class="mb-10 flex flex-wrap items-end justify-between gap-x-8 gap-y-4 sm:mb-12">
    <div class="max-w-xl">
        @isset($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endisset
        <h2 class="section-title mt-3">{{ $title }}</h2>
        @isset($text)<p class="mt-3 text-ink-600">{{ $text }}</p>@endisset
    </div>
    @isset($link)
        <a href="{{ $link }}" class="group inline-flex items-center gap-2 text-sm font-medium text-ink-900">
            <span class="border-b border-ink-900/30 pb-0.5 transition group-hover:border-ink-900">{{ $linkLabel ?? 'Tout voir' }}</span>
            <x-icon name="arrow-right" class="h-4 w-4 transition group-hover:translate-x-1" />
        </a>
    @endisset
</div>
