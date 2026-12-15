<!DOCTYPE html>
<html lang="fr">
<head>
    @include('layouts.partials.head')
</head>
<body class="flex min-h-screen flex-col font-sans" data-cart-count="{{ $cartCount }}" data-cart-url="{{ route('cart.store') }}">
    <a href="#contenu" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-ink-900 focus:px-4 focus:py-2 focus:text-white">Aller au contenu</a>

    @include('layouts.partials.header')

    <main id="contenu" class="flex-1">
        @if (session()->hasAny(['success', 'error', 'warning', 'info']))
            <div class="container-page pt-6"><x-flash /></div>
        @endif
        {{ $slot }}
    </main>

    @include('layouts.partials.footer')
    <x-toasts />
</body>
</html>
