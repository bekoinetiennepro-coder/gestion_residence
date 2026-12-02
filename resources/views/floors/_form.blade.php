@csrf

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">

    <div>
        <label class="mb-2 block text-sm font-semibold text-slate-700">
            Nom de l'étage *
        </label>
        <input type="text"
               name="name"
               value="{{ old('name', $floor->name ?? '') }}"
               placeholder="Ex : Premier étage"
               required
               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-slate-700">
            Code de l'étage *
        </label>
        <input type="text"
               name="code"
               value="{{ old('code', $floor->code ?? '') }}"
               placeholder="Ex : ETG-01"
               required
               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
        @error('code')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-slate-700">
            Numéro du niveau *
        </label>
        <input type="number"
               name="level_number"
               min="0"
               max="100"
               value="{{ old('level_number', $floor->level_number ?? 0) }}"
               required
               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
        <p class="mt-1 text-xs text-slate-500">
            Rez-de-chaussée : 0, premier étage : 1, deuxième étage : 2.
        </p>
        @error('level_number')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="mb-2 block text-sm font-semibold text-slate-700">
            Statut
        </label>

        <label class="flex items-center gap-3 rounded-xl border border-slate-200 p-3">
            <input type="checkbox"
                   name="is_active"
                   value="1"
                   @checked(old('is_active', $floor->is_active ?? true))
                   class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
            <span class="text-sm font-medium text-slate-700">
                Étage actif
            </span>
        </label>
    </div>

    <div class="md:col-span-2">
        <label class="mb-2 block text-sm font-semibold text-slate-700">
            Description
        </label>
        <textarea name="description"
                  rows="4"
                  placeholder="Informations complémentaires sur cet étage..."
                  class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">{{ old('description', $floor->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

</div>

<div class="mt-6 flex flex-col-reverse gap-3 border-t border-slate-200 pt-5 sm:flex-row sm:justify-end">

    <a href="{{ route('residences.buildings.floors.index', [$residence, $building]) }}"
       class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
        Annuler
    </a>

    <button type="submit"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">
        <i class="fas fa-save"></i>
        {{ $submitLabel }}
    </button>

</div>
