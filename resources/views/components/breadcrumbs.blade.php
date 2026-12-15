@props(['items' => []])
<nav aria-label="Fil d'Ariane" {{ $attributes->merge(['class' => 'text-sm text-sand-600']) }}>
    <ol class="flex flex-wrap items-center gap-1.5">
        <li><a href="{{ route('home') }}" class="hover:text-primary-600">Accueil</a></li>
        @foreach ($items as $label => $url)
            <li aria-hidden="true"><x-icon name="chevron-right" class="h-3.5 w-3.5 text-sand-400" /></li>
            <li>
                @if ($url && ! $loop->last)
                    <a href="{{ $url }}" class="hover:text-primary-600">{{ $label }}</a>
                @else
                    <span class="font-medium text-sand-800" aria-current="page">{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
