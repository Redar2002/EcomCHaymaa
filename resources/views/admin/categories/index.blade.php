<x-admin-layout title="Catégories">
    <x-admin.page-header title="Catégories" :subtitle="$categories->count().' catégorie(s)'">
        <x-slot:actions><x-button :href="route('admin.categories.create')" icon="plus">Nouvelle catégorie</x-button></x-slot:actions>
    </x-admin.page-header>
    <div class="overflow-hidden rounded-3xl bg-white shadow-soft">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-sand-100 text-xs uppercase tracking-wider text-sand-600">
                    <tr><th class="px-5 py-3">Position</th><th class="px-5 py-3">Catégorie</th><th class="px-5 py-3">Produits</th><th class="px-5 py-3">Vedette</th><th class="px-5 py-3 text-right">Actions</th></tr>
                </thead>
                <tbody class="divide-y divide-sand-200">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-sand-50">
                            <td class="px-5 py-3 text-sand-500">{{ $category->position }}</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($category->imageUrl())
                                        <img src="{{ $category->imageUrl() }}" alt="" class="h-12 w-12 rounded-xl object-cover">
                                    @else
                                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-sand-200 text-sand-500"><x-icon name="photo" /></span>
                                    @endif
                                    <div>
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="font-medium hover:text-primary-600">{{ $category->name }}</a>
                                        <p class="text-xs text-sand-500">/{{ $category->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3">{{ $category->products_count }}</td>
                            <td class="px-5 py-3">@if ($category->is_featured)<x-badge color="rose">Oui</x-badge>@else<span class="text-sand-400">—</span>@endif</td>
                            <td class="px-5 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-full p-2 text-sand-500 hover:bg-sand-100 hover:text-primary-600" title="Modifier"><x-icon name="pencil" class="h-4 w-4" /></a>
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
