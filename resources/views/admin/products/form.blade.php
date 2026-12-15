@php
    $editing = $product->exists;
    $sizeRows = old('sizes', $editing ? $product->sizes->map(fn ($s) => ['size' => $s->size, 'stock' => $s->stock])->all() : [['size' => '', 'stock' => 0]]);
@endphp
<x-admin-layout :title="$editing ? 'Modifier '.$product->name : 'Nouveau produit'">
    <x-admin.page-header :title="$editing ? $product->name : 'Nouveau produit'" :subtitle="$editing ? 'Dernière modification le '.$product->updated_at->translatedFormat('d F Y à H:i') : null">
        <x-slot:actions>
            <x-button :href="route('admin.products.index')" variant="secondary">Retour</x-button>
            @if ($editing && $product->is_active)
                <x-button :href="route('products.show', $product)" variant="ghost" icon="eye" target="_blank">Voir</x-button>
            @endif
        </x-slot:actions>
    </x-admin.page-header>

    @if ($errors->any())
        <x-alert type="error" class="mb-6">Le formulaire contient des erreurs, merci de les corriger.</x-alert>
    @endif

    <form method="POST" action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" class="grid gap-6 xl:grid-cols-3">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="space-y-6 xl:col-span-2">
            <x-admin.card title="Informations">
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-input name="name" label="Nom du produit" :value="$product->name" required class="sm:col-span-2" />
                    <x-input name="slug" label="Slug (URL)" :value="$product->slug" hint="Laissez vide pour le générer automatiquement." class="sm:col-span-2" />
                    <x-select name="category_id" label="Catégorie" :options="$categories->pluck('name', 'id')" :value="$product->category_id" placeholder="Choisir…" required />
                    <x-select name="segment" label="Segment" :options="$segments" :value="$product->segment" placeholder="Choisir…" required />
                    <x-select name="material" label="Matière" :options="$materials" :value="$product->material" placeholder="Choisir…" required class="sm:col-span-2" />
                    <x-textarea name="description" label="Description" :value="$product->description" rows="6" class="sm:col-span-2" />
                </div>
            </x-admin.card>

            <x-admin.card title="Tailles & stock">
                <div x-data="{ rows: @js(array_values($sizeRows)), presets: @js($sizePresets),
                               add() { this.rows.push({ size: '', stock: 0 }) },
                               remove(i) { this.rows.splice(i, 1) },
                               apply(key) { const existing = this.rows.filter(r => r.size); this.rows = this.presets[key].map(s => existing.find(r => r.size === s) || { size: s, stock: 0 }) } }">
                    <div class="mb-4 flex flex-wrap items-center gap-2 text-sm">
                        <span class="text-ink-500">Préremplir :</span>
                        <button type="button" class="chip" @click="apply('adult')">Adulte XS→XXL</button>
                        <button type="button" class="chip" @click="apply('kids')">Enfant</button>
                        <button type="button" class="chip" @click="apply('shoes')">Pointures</button>
                        <button type="button" class="chip" @click="apply('unique')">Taille unique</button>
                    </div>
                    @error('sizes')<p class="mb-3 text-sm font-medium text-red-600">{{ $message }}</p>@enderror
                    <div class="space-y-2">
                        <template x-for="(row, i) in rows" :key="i">
                            <div class="flex items-center gap-2">
                                <input type="text" :name="`sizes[${i}][size]`" x-model="row.size" placeholder="Taille (ex. M)" class="form-control" aria-label="Taille" maxlength="20">
                                <input type="number" :name="`sizes[${i}][stock]`" x-model.number="row.stock" min="0" class="form-control w-32" aria-label="Stock">
                                <button type="button" @click="remove(i)" class="rounded-full p-2 text-ink-500 hover:bg-red-50 hover:text-red-600" aria-label="Retirer la taille"><x-icon name="trash" class="h-4 w-4" /></button>
                            </div>
                        </template>
                    </div>
                    @foreach ($errors->get('sizes.*') as $messages)
                        <p class="mt-2 text-sm font-medium text-red-600">{{ $messages[0] }}</p>
                    @endforeach
                    <x-button type="button" variant="soft" size="sm" icon="plus" class="mt-4" @click="add">Ajouter une taille</x-button>
                </div>
            </x-admin.card>

            <x-admin.card title="Images">
                @if ($editing && $product->images->isNotEmpty())
                    <div class="mb-5 grid grid-cols-3 gap-3 sm:grid-cols-5">
                        @foreach ($product->images as $image)
                            <div class="group relative overflow-hidden rounded-2xl bg-ink-100">
                                <img src="{{ $image->url() }}" alt="" class="aspect-[4/5] w-full object-cover">
                                @if ($loop->first)<x-badge color="dark" class="absolute left-2 top-2">Principale</x-badge>@endif
                                <div class="absolute right-1 top-1 rounded-full bg-white/90">
                                    <x-confirm-delete :action="route('admin.products.images.destroy', [$product, $image])" icon-only title="Supprimer l'image" message="L'image sera définitivement supprimée." label="Supprimer l'image" />
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
                <div x-data="{ previews: [] }">
                    <label for="images" class="flex cursor-pointer flex-col items-center justify-center rounded-2xl border border-dashed border-ink-300 bg-cream-100/60 px-6 py-10 text-center transition hover:border-primary-400 hover:bg-primary-50/40">
                        <x-icon name="photo" class="h-10 w-10 text-ink-400" />
                        <span class="mt-2 font-medium">Ajouter des images</span>
                        <span class="text-xs text-ink-500">JPG, PNG ou WebP · 4 Mo max par image · 8 à la fois</span>
                    </label>
                    <input id="images" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple class="sr-only"
                           @change="previews = Array.from($event.target.files).map(f => ({ name: f.name, url: URL.createObjectURL(f) }))">
                    <div x-show="previews.length" x-cloak class="mt-4 grid grid-cols-3 gap-3 sm:grid-cols-5">
                        <template x-for="p in previews" :key="p.url">
                            <figure class="overflow-hidden rounded-2xl bg-ink-100">
                                <img :src="p.url" :alt="p.name" class="aspect-[4/5] w-full object-cover">
                                <figcaption class="truncate px-2 py-1 text-xs text-ink-500" x-text="p.name"></figcaption>
                            </figure>
                        </template>
                    </div>
                    @error('images')<p class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>@enderror
                    @foreach ($errors->get('images.*') as $messages)
                        <p class="mt-2 text-sm font-medium text-red-600">{{ $messages[0] }}</p>
                    @endforeach
                </div>
            </x-admin.card>
        </div>

        <div class="space-y-6">
            <x-admin.card title="Prix">
                <div class="space-y-5">
                    <x-input name="price" type="number" step="0.01" min="0" label="Prix (MAD)" :value="$product->price" required />
                    <x-input name="sale_price" type="number" step="0.01" min="0" label="Prix promo (MAD)" :value="$product->sale_price" hint="Laissez vide si pas de promotion." />
                </div>
            </x-admin.card>
            <x-admin.card title="Visibilité">
                <div class="space-y-4">
                    <label class="flex items-center gap-3 text-sm">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="h-5 w-5 rounded-md border-ink-200 text-primary-500 focus:ring-primary-200">
                        <span><span class="font-medium">Actif</span><br><span class="text-ink-500">Visible dans la boutique</span></span>
                    </label>
                    <label class="flex items-center gap-3 text-sm">
                        <input type="hidden" name="is_featured" value="0">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="h-5 w-5 rounded-md border-ink-200 text-primary-500 focus:ring-primary-200">
                        <span><span class="font-medium">Mis en avant</span><br><span class="text-ink-500">Affiché dans « Les plus aimés »</span></span>
                    </label>
                </div>
            </x-admin.card>
            <x-button size="lg" class="w-full">{{ $editing ? 'Enregistrer les modifications' : 'Créer le produit' }}</x-button>
        </div>
    </form>

    @if ($editing)
        <div class="mt-10 flex justify-end">
            <x-confirm-delete :action="route('admin.products.destroy', $product)" label="Supprimer ce produit" :message="'Le produit « '.$product->name.' » et ses images seront supprimés. Les commandes passées sont conservées.'" />
        </div>
    @endif
</x-admin-layout>
