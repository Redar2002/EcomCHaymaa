@props(['action', 'message' => 'Cette action est irréversible.', 'title' => 'Confirmer la suppression', 'label' => 'Supprimer', 'iconOnly' => false])
<div x-data="{ open: false }" class="inline-block">
    @if ($iconOnly)
        <button type="button" @click="open = true" class="btn-icon h-9 w-9 text-ink-500 hover:!bg-red-50 hover:!text-red-700" title="{{ $label }}" aria-label="{{ $label }}">
            <x-icon name="trash" class="h-4 w-4" />
        </button>
    @else
        <x-button type="button" variant="secondary" size="sm" icon="trash" @click="open = true" class="hover:!border-red-600 hover:!text-red-700">{{ $label }}</x-button>
    @endif

    <template x-teleport="body">
        <div x-show="open" x-cloak class="fixed inset-0 z-[80] flex items-end justify-center p-4 sm:items-center" @keydown.escape.window="open = false">
            <div x-show="open" x-transition.opacity class="absolute inset-0 bg-ink-900/40 backdrop-blur-[2px]" @click="open = false"></div>
            <div x-show="open" x-transition:enter="transition ease-soft duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0"
                 class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-lift" role="alertdialog" aria-modal="true" aria-labelledby="cd-title-{{ $attributes->get('id', md5($action)) }}">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-red-50 text-red-700"><x-icon name="trash" class="h-5 w-5" /></span>
                <h3 id="cd-title-{{ $attributes->get('id', md5($action)) }}" class="mt-4 text-lg font-medium">{{ $title }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-600">{{ $message }}</p>
                <form method="POST" action="{{ $action }}" class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    @csrf
                    @method('DELETE')
                    <x-button type="button" variant="secondary" @click="open = false">Annuler</x-button>
                    <x-button variant="danger">{{ $label }}</x-button>
                </form>
            </div>
        </div>
    </template>
</div>
