@props(['items' => []])
<nav aria-label="Fil d'Ariane" {{ $attributes->merge(['class' => 'text-[0.8125rem] text-ink-500']) }}>
    <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
        <li><a href="{{ route('home') }}" class="transition hover:text-ink-900">Accueil</a></li>
        @foreach ($items as $label => $url)
            <li aria-hidden="true" class="text-ink-300">/</li>
            <li>
                @if ($url && ! $loop->last)
                    <a href="{{ $url }}" class="transition hover:text-ink-900">{{ $label }}</a>
                @else
                    <span class="text-ink-800" aria-current="page">{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
