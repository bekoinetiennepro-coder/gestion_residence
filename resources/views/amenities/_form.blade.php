
@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <div>
        <label class="block text-sm font-medium mb-2">Nom de l'équipement *</label>
        <input type="text"
               name="name"
               value="{{ old('name', $amenity->name ?? '') }}"
               required
               placeholder="Ex : Climatisation"
               class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700">
        @error('name')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Code *</label>
        <input type="text"
               name="code"
               value="{{ old('code', $amenity->code ?? '') }}"
               required
               placeholder="Ex : CLIM"
               class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700">
        @error('code')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Catégorie</label>
        <select name="category"
                class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700">
            <option value="">Choisir une catégorie</option>

            @foreach([
                'Confort',
                'Technologie',
                'Salle de bain',
                'Cuisine',
                'Sécurité',
                'Loisirs',
                'Services',
                'Stationnement',
                'Accessibilité',
                'Autre'
            ] as $category)
                <option value="{{ $category }}"
                    @selected(old('category', $amenity->category ?? '') === $category)>
                    {{ $category }}
                </option>
            @endforeach
        </select>
        @error('category')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Icône Font Awesome</label>
        <input type="text"
               name="icon"
               value="{{ old('icon', $amenity->icon ?? '') }}"
               placeholder="Ex : fas fa-snowflake"
               class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700">
        <p class="text-xs text-slate-500 mt-1">
            Exemple : fas fa-wifi, fas fa-tv, fas fa-car.
        </p>
        @error('icon')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-2">Description</label>
        <textarea name="description"
                  rows="4"
                  placeholder="Description de l'équipement..."
                  class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700">{{ old('description', $amenity->description ?? '') }}</textarea>
        @error('description')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2">
            <input type="checkbox"
                   name="is_active"
                   value="1"
                   @checked(old('is_active', $amenity->is_active ?? true))
                   class="rounded border-slate-300 text-indigo-600">
            <span class="text-sm font-medium">Équipement actif</span>
        </label>
    </div>

</div>

<div class="flex flex-col sm:flex-row justify-end gap-3 pt-5 border-t mt-6">
    <a href="{{ route('residences.amenities.index', $residence) }}"
       class="px-5 py-2.5 rounded-lg border text-center hover:bg-slate-50 dark:hover:bg-slate-700">
        Annuler
    </a>

    <button type="submit"
            class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
        {{ $submitLabel }}
    </button>
</div>
