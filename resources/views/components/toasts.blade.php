<div x-data class="pointer-events-none fixed inset-x-0 bottom-4 z-[60] flex flex-col items-center gap-2 px-4 sm:bottom-auto sm:right-4 sm:top-20 sm:items-end" aria-live="polite">
    <template x-for="toast in $store.toasts.items" :key="toast.id">
        <div x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
             class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-2xl bg-white px-4 py-3 text-sm shadow-cosy ring-1"
             :class="toast.type === 'error' ? 'ring-red-200 text-red-800' : 'ring-emerald-200 text-sand-800'">
            <span class="mt-0.5 h-2.5 w-2.5 shrink-0 rounded-full" :class="toast.type === 'error' ? 'bg-red-500' : 'bg-emerald-500'"></span>
            <p class="flex-1" x-text="toast.message"></p>
            <a x-show="toast.type !== 'error'" href="{{ route('cart.index') }}" class="shrink-0 font-semibold text-primary-600 hover:underline">Voir le panier</a>
            <button type="button" @click="$store.toasts.remove(toast.id)" class="text-sand-400 hover:text-sand-700" aria-label="Fermer">&times;</button>
        </div>
    </template>
</div>
