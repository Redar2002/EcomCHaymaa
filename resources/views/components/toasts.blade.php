<div x-data class="pointer-events-none fixed inset-x-0 bottom-20 z-[90] flex flex-col items-center gap-2 px-4 sm:bottom-auto sm:left-auto sm:right-6 sm:top-24 sm:items-end" aria-live="polite">
    <template x-for="toast in $store.toasts.items" :key="toast.id">
        <div x-transition:enter="transition ease-soft duration-300" x-transition:enter-start="opacity-0 translate-y-3" x-transition:enter-end="opacity-100 translate-y-0"
             class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-xl bg-ink-900 px-4 py-3.5 text-sm text-white shadow-lift">
            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full" :class="toast.type === 'error' ? 'bg-red-500' : 'bg-primary-500'">
                <svg x-show="toast.type !== 'error'" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                <span x-show="toast.type === 'error'" class="text-xs font-bold">!</span>
            </span>
            <p class="flex-1 leading-snug" x-text="toast.message"></p>
            <a x-show="toast.type !== 'error'" href="{{ route('cart.index') }}" class="shrink-0 font-medium text-sand-300 underline-offset-4 hover:underline">Panier</a>
            <button type="button" @click="$store.toasts.remove(toast.id)" class="-mr-1 shrink-0 text-white/50 hover:text-white" aria-label="Fermer">&times;</button>
        </div>
    </template>
</div>
