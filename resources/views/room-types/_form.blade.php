
@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">

    <div>
        <label class="block text-sm font-medium mb-2">Nom du type *</label>
        <input type="text"
               name="name"
               value="{{ old('name', $roomType->name ?? '') }}"
               required
               placeholder="Ex : Chambre double"
               class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700">
        @error('name')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Code *</label>
        <input type="text"
               name="code"
               value="{{ old('code', $roomType->code ?? '') }}"
               required
               placeholder="Ex : CH-DOUBLE"
               class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700">
        @error('code')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Capacité totale *</label>
        <input type="number"
               name="default_capacity"
               min="1"
               max="100"
               value="{{ old('default_capacity', $roomType->default_capacity ?? 2) }}"
               required
               class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700">
        @error('default_capacity')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Nombre d'adultes *</label>
        <input type="number"
               name="default_adults"
               min="1"
               max="100"
               value="{{ old('default_adults', $roomType->default_adults ?? 2) }}"
               required
               class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700">
        @error('default_adults')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-2">Nombre d'enfants *</label>
        <input type="number"
               name="default_children"
               min="0"
               max="100"
               value="{{ old('default_children', $roomType->default_children ?? 0) }}"
               required
               class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700">
        @error('default_children')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-medium mb-2">Description</label>
        <textarea name="description"
                  rows="4"
                  placeholder="Description du type de chambre..."
                  class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700">{{ old('description', $roomType->description ?? '') }}</textarea>
        @error('description')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label class="inline-flex items-center gap-2">
            <input type="checkbox"
                   name="is_active"
                   value="1"
                   @checked(old('is_active', $roomType->is_active ?? true))
                   class="rounded border-slate-300 text-indigo-600">
            <span class="text-sm font-medium">Type de chambre actif</span>
        </label>
    </div>

</div>

<div class="flex flex-col sm:flex-row justify-end gap-3 pt-5 border-t mt-6">
    <a href="{{ route('residences.room-types.index', $residence) }}"
       class="px-5 py-2.5 rounded-lg border text-center hover:bg-slate-50 dark:hover:bg-slate-700">
        Annuler
    </a>

    <button type="submit"
            class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
        {{ $submitLabel }}
    </button>
</div>
