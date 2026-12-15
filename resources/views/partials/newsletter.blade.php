<section class="container-page pb-20 sm:pb-24" aria-labelledby="newsletter-title">
    <div class="relative overflow-hidden rounded-3xl bg-sage-100 px-6 py-14 sm:px-12 lg:py-16">
        <svg class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 text-sage-300/60" viewBox="0 0 200 200" aria-hidden="true"><circle cx="100" cy="100" r="99" fill="none" stroke="currentColor"/><circle cx="100" cy="100" r="70" fill="none" stroke="currentColor"/></svg>
        <div class="relative grid items-center gap-8 lg:grid-cols-2" x-data="newsletter(@js(route('newsletter.store')))">
            <div>
                <p class="eyebrow !text-sage-700">Newsletter</p>
                <h2 id="newsletter-title" class="section-title mt-3">Rejoignez le cercle cosy</h2>
                <p class="mt-3 max-w-md text-ink-600">Nouveautés en avant-première, ventes privées et conseils douceur. Un e-mail par mois, pas plus.</p>
            </div>
            <div>
                @if (session('newsletter_success'))
                    <x-alert type="success">{{ session('newsletter_success') }}</x-alert>
                @else
                    <p x-show="done" x-cloak class="flex items-center gap-2 font-medium text-sage-700"><x-icon name="check-circle" class="h-5 w-5" /> Merci ! Vous êtes bien inscrit(e) à notre newsletter.</p>
                    <form x-show="!done" method="POST" action="{{ route('newsletter.store') }}" @submit.prevent="submit" class="flex flex-col gap-3 sm:flex-row">
                        @csrf
                        <label for="newsletter-email" class="sr-only">Adresse e-mail</label>
                        <input id="newsletter-email" type="email" name="email" x-model="email" required autocomplete="email" placeholder="Votre adresse e-mail" class="form-control h-12 flex-1 border-transparent">
                        <input type="text" name="website" x-model="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
                        <x-button variant="dark" size="lg" ::disabled="loading">S'inscrire</x-button>
                    </form>
                    <p x-show="error" x-text="error" x-cloak class="form-error"></p>
                    @error('email', 'newsletter')<p class="form-error">{{ $message }}</p>@enderror
                    <p class="mt-3 text-xs text-ink-500">Désinscription en un clic. Vos données restent chez nous.</p>
                @endif
            </div>
        </div>
    </div>
</section>
