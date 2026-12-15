@props(['action', 'message' => 'Cette action est irréversible.', 'title' => 'Confirmer la suppression', 'label' => 'Supprimer', 'iconOnly' => false])
<div x-data="{ open: false }" class="inline-block">
    @if ($iconOnly)
        <button type="button" @click="open = true" class="rounded-full p-2 text-sand-500 transition hover:bg-red-50 hover:text-red-600" title="{{ $label }}" aria-label="{{ $label }}">
            <x-icon name="trash" class="h-4 w-4" />
        </button>
    @else
        <x-button type="button" variant="secondary" size="sm" icon="trash" @click="open = true" class="hover:!border-red-300 hover:!text-red-600">{{ $label }}</x-button>
    @endif

    <template x-teleport="body">
        <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-sand-900/50 p-4" @keydown.escape.window="open = false">
            <div @click.outside="open = false" x-show="open" x-transition class="w-full max-w-md rounded-3xl bg-white p-6 shadow-cosy" role="dialog" aria-modal="true">
                <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-600"><x-icon name="trash" class="h-6 w-6" /></div>
                <h3 class="text-lg font-semibold">{{ $title }}</h3>
                <p class="mt-2 text-sm text-sand-600">{{ $message }}</p>
                <form method="POST" action="{{ $action }}" class="mt-6 flex justify-end gap-3">
                    @csrf
                    @method('DELETE')
                    <x-button type="button" variant="secondary" @click="open = false">Annuler</x-button>
                    <x-button variant="danger">{{ $label }}</x-button>
                </form>
            </div>
        </div>
    </template>
</div>
