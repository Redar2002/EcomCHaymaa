@php $editing = $category->exists; @endphp
<x-admin-layout :title="$editing ? 'Modifier '.$category->name : 'Nouvelle catégorie'">
    <x-admin.page-header :title="$editing ? $category->name : 'Nouvelle catégorie'">
        <x-slot:actions><x-button :href="route('admin.categories.index')" variant="secondary">Retour</x-button></x-slot:actions>
    </x-admin.page-header>
    <form method="POST" action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}" enctype="multipart/form-data" class="max-w-3xl space-y-6">
        @csrf
        @if ($editing) @method('PUT') @endif
        <x-admin.card title="Informations">
            <div class="grid gap-5 sm:grid-cols-2">
                <x-input name="name" label="Nom" :value="$category->name" required class="sm:col-span-2" />
                <x-input name="slug" label="Slug (URL)" :value="$category->slug" hint="Généré automatiquement si vide." />
                <x-input name="position" type="number" min="0" label="Position" :value="$category->position" />
                <x-textarea name="description" label="Description" :value="$category->description" rows="3" class="sm:col-span-2" />
                <label class="flex items-center gap-3 text-sm sm:col-span-2">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $category->is_featured)) class="h-5 w-5 rounded-md border-sand-300 text-primary-500 focus:ring-primary-300">
                    <span><span class="font-medium">Mettre en vedette</span> — affichée sur la page d'accueil</span>
                </label>
            </div>
        </x-admin.card>
        <x-admin.card title="Image">
            <div x-data="{ preview: @js($category->imageUrl()) }" class="flex flex-wrap items-start gap-5">
                <div class="h-32 w-32 overflow-hidden rounded-2xl bg-sand-200">
                    <img x-show="preview" :src="preview" alt="" class="h-full w-full object-cover">
                </div>
                <div class="space-y-3">
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp" @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : preview"
                           class="block text-sm file:mr-4 file:rounded-full file:border-0 file:bg-primary-50 file:px-4 file:py-2 file:font-semibold file:text-primary-700 hover:file:bg-primary-100">
                    @error('image')<p class="text-sm font-medium text-red-600">{{ $message }}</p>@enderror
                    @if ($editing && $category->image_path)
                        <label class="flex items-center gap-2 text-sm text-sand-600"><input type="checkbox" name="remove_image" value="1" class="rounded border-sand-300 text-primary-500"> Supprimer l'image actuelle</label>
                    @endif
                </div>
            </div>
        </x-admin.card>
        <x-button size="lg">{{ $editing ? 'Enregistrer' : 'Créer la catégorie' }}</x-button>
    </form>
</x-admin-layout>
