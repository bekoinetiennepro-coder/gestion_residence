
@csrf

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <div>
        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">
            Nom du bâtiment *
        </label>

        <input type="text" name="name"
               value="{{ old('name', $building->name ?? '') }}"
               placeholder="Ex : Bâtiment principal"
               required
               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">

        @error('name')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">
            Code du bâtiment *
        </label>

        <input type="text" name="code"
               value="{{ old('code', $building->code ?? '') }}"
               placeholder="Ex : BAT-A"
               required
               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">

        @error('code')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">
            Nombre d'étages *
        </label>

        <input type="number" name="number_of_floors"
               min="0" max="100"
               value="{{ old('number_of_floors', $building->number_of_floors ?? 1) }}"
               required
               class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">

        @error('number_of_floors')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-3 pt-8">
        <input type="checkbox" name="is_active" value="1"
               id="is_active"
               @checked(old('is_active', $building->is_active ?? true))
               class="w-5 h-5 rounded text-indigo-600 focus:ring-indigo-500">

        <label for="is_active" class="text-sm font-semibold text-slate-700 dark:text-slate-300">
            Bâtiment actif
        </label>
    </div>

    <div class="md:col-span-2">
        <label class="block text-sm font-semibold text-slate-700 dark:text-slate-300 mb-2">
            Description
        </label>

        <textarea name="description" rows="4"
                  placeholder="Décrivez le bâtiment..."
                  class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-900 dark:text-white px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none">{{ old('description', $building->description ?? '') }}</textarea>

        @error('description')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

</div>

<div class="flex flex-col sm:flex-row justify-end gap-3 mt-8 pt-6 border-t border-slate-200 dark:border-slate-800">

    <a href="{{ route('residences.buildings.index', $residence) }}"
       class="px-5 py-3 text-center rounded-xl border border-slate-300 dark:border-slate-700 text-slate-700 dark:text-slate-300 font-semibold hover:bg-slate-50 dark:hover:bg-slate-800">
        Annuler
    </a>

    <button type="submit"
            class="px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold shadow-lg shadow-indigo-600/20">
        <i class="fas fa-save mr-2"></i>
        {{ isset($building) ? 'Enregistrer les modifications' : 'Créer le bâtiment' }}
    </button>

</div>
