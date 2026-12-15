<!DOCTYPE html>
<html lang="fr">
<head>
    @include('layouts.partials.head')
</head>
<body class="font-sans">
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="relative hidden overflow-hidden bg-sand-100 lg:block">
            <img src="{{ asset(config('shop.hero_image')) }}" alt="" class="absolute inset-0 h-full w-full object-cover">
            <div class="relative flex h-full flex-col justify-between p-12">
                <a href="{{ route('home') }}" class="self-start rounded-full bg-cream/90 px-4 py-2 backdrop-blur"><x-logo /></a>
                <div class="max-w-md rounded-3xl bg-cream-50/90 p-8 shadow-lift backdrop-blur-md">
                    <p class="eyebrow">Espace client</p>
                    <h2 class="mt-3 font-display text-3xl font-medium leading-tight text-ink-900">Le confort à la maison, avec élégance.</h2>
                    <p class="mt-3 text-ink-600">Suivez vos commandes et commandez plus vite grâce à votre espace personnel.</p>
                </div>
            </div>
        </div>
        <div class="flex flex-col px-6 py-10 sm:px-12">
            <a href="{{ route('home') }}" class="mb-12 self-center lg:hidden"><x-logo /></a>
            <a href="{{ route('home') }}" class="hidden items-center gap-2 self-end text-sm text-ink-500 transition hover:text-ink-900 lg:inline-flex"><x-icon name="arrow-left" class="h-4 w-4" /> Retour à la boutique</a>
            <div class="mx-auto flex w-full max-w-sm flex-1 flex-col justify-center py-8">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
