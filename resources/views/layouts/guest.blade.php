<!DOCTYPE html>
<html lang="fr">
<head>
    @include('layouts.partials.head')
</head>
<body class="font-sans">
    <div class="flex min-h-screen">
        <div class="relative hidden w-1/2 overflow-hidden bg-brand-gradient lg:block">
            <div class="absolute -left-20 -top-20 h-96 w-96 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-32 right-0 h-[28rem] w-[28rem] rounded-full bg-white/10"></div>
            <div class="relative flex h-full flex-col justify-between p-12 text-white">
                <a href="{{ route('home') }}"><x-logo light /></a>
                <div>
                    <h2 class="font-display text-4xl font-semibold leading-tight text-white">Le confort à la maison,<br>en toute douceur.</h2>
                    <p class="mt-4 max-w-md text-white/90">Suivez vos commandes, retrouvez vos adresses et commandez plus vite grâce à votre espace client.</p>
                </div>
                <p class="text-sm text-white/80">{{ '@'.config('shop.contact.instagram') }}</p>
            </div>
        </div>
        <div class="flex w-full flex-col items-center justify-center px-6 py-12 lg:w-1/2">
            <a href="{{ route('home') }}" class="mb-8 lg:hidden"><x-logo /></a>
            <div class="w-full max-w-md">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
