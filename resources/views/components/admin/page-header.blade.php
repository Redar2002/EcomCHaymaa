@props(['title', 'subtitle' => null, 'eyebrow' => null])
<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div class="min-w-0">
        @if ($eyebrow)<p class="eyebrow mb-2">{{ $eyebrow }}</p>@endif
        <h1 class="font-display text-2xl font-medium tracking-tight text-ink-900 sm:text-[2rem]">{{ $title }}</h1>
        @if ($subtitle)<p class="mt-1.5 text-sm text-ink-500">{{ $subtitle }}</p>@endif
    </div>
    @isset($actions)<div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>@endisset
</div>
