<x-admin-layout title="Catégories">
    <x-admin.page-header title="Catégories" :subtitle="$categories->count().' catégorie(s)'">
        <x-slot:actions><x-button :href="route('admin.categories.create')" icon="plus">Nouvelle catégorie</x-button></x-slot:actions>
    </x-admin.page-header>
    <div class="overflow-hidden rounded-2xl bg-white shadow-ring">
        <div class="overflow-x-auto">
            <table class="table-base">
                <thead>
                    <tr><th>Position</th><th>Catégorie</th><th>Produits</th><th>Vedette</th><th class="text-right">Actions</th></tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td class="text-ink-500">{{ $category->position }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    @if ($category->imageUrl())
                                        <img src="{{ $category->imageUrl() }}" alt="" class="h-12 w-12 rounded-xl object-cover">
                                    @else
                                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-ink-100 text-ink-500"><x-icon name="photo" /></span>
                                    @endif
                                    <div>
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="font-medium hover:text-primary-700">{{ $category->name }}</a>
                                        <p class="text-xs text-ink-500">/{{ $category->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $category->products_count }}</td>
                            <td>@if ($category->is_featured)<x-badge color="rose">Oui</x-badge>@else<span class="text-ink-400">—</span>@endif</td>
                            <td>
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-full p-2 text-ink-500 hover:bg-cream-200 hover:text-primary-700" title="Modifier"><x-icon name="pencil" class="h-4 w-4" /></a>
                                    <x-confirm-delete :action="route('admin.categories.destroy', $category)" icon-only :message="'La catégorie « '.$category->name.' » sera supprimée (uniquement si elle ne contient aucun produit).'" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <x-admin.empty>Aucune catégorie.</x-admin.empty>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
