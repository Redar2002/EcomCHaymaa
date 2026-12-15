<section class="container-page mt-20">
    <div class="relative overflow-hidden rounded-4xl bg-rose-100 px-6 py-12 sm:px-12">
        <div class="absolute -right-16 -top-16 h-56 w-56 rounded-full bg-rose-200/70"></div>
        <div class="absolute -bottom-20 left-10 h-48 w-48 rounded-full bg-primary-100/70"></div>
        <div class="relative mx-auto max-w-2xl text-center" x-data="newsletter(@js(route('newsletter.store')))">
            <h2 class="section-title">Rejoignez le cercle cosy</h2>
            <p class="mt-3 text-sand-700">Nouveautés, ventes privées et petites attentions : inscrivez-vous à notre newsletter.</p>

            @if (session('newsletter_success'))
                <x-alert type="success" class="mx-auto mt-6 max-w-md text-left">{{ session('newsletter_success') }}</x-alert>
            @else
                <p x-show="done" x-cloak class="mt-6 font-semibold text-emerald-700">Merci ! Vous êtes bien inscrit(e) à notre newsletter.</p>
                <form x-show="!done" method="POST" action="{{ route('newsletter.store') }}" @submit.prevent="submit" class="mx-auto mt-6 flex max-w-md flex-col gap-3 sm:flex-row">
                    @csrf
                    <label for="newsletter-email" class="sr-only">Adresse e-mail</label>
                    <input id="newsletter-email" type="email" name="email" x-model="email" required placeholder="votre@email.com" class="form-control flex-1 rounded-full">
                    <input type="text" name="website" x-model="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                    <x-button variant="gradient" ::disabled="loading">S'inscrire</x-button>
                </form>
                <p x-show="error" x-text="error" x-cloak class="mt-2 text-sm text-red-600"></p>
                @error('email', 'newsletter')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
            @endif
        </div>
    </div>
</section>
