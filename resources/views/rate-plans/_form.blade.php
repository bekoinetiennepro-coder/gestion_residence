
<div class="space-y-5">

    <div>
        <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-2">
            Nom du plan tarifaire *
        </label>
        <input type="text"
               name="name"
               id="name"
               value="{{ old('name', $ratePlan->name ?? '') }}"
               placeholder="Ex : Tarif standard, Petit-déjeuner inclus..."
               required
               maxlength="120"
               class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500">

        @error('name')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="code" class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-2">
            Code du plan *
        </label>
        <input type="text"
               name="code"
               id="code"
               value="{{ old('code', $ratePlan->code ?? '') }}"
               placeholder="Ex : STANDARD"
               required
               maxlength="50"
               class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500">

        @error('code')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror

        <p class="text-xs text-slate-500 mt-1">
            Le code doit être unique dans cette résidence.
        </p>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-slate-700 dark:text-slate-200 mb-2">
            Description
        </label>
        <textarea name="description"
                  id="description"
                  rows="4"
                  placeholder="Décris les conditions de ce plan tarifaire..."
                  class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $ratePlan->description ?? '') }}</textarea>

        @error('description')
            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

        <div class="rounded-lg border border-slate-200 dark:border-slate-700 p-4">
            <label class="flex items-center gap-3">
                <input type="checkbox"
                       name="is_refundable"
                       value="1"
                       {{ old('is_refundable', $ratePlan->is_refundable ?? true) ? 'checked' : '' }}
                       class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">

                <span>
                    <span class="block text-sm font-medium text-slate-800 dark:text-white">
                        Tarif remboursable
                    </span>
                    <span class="block text-xs text-slate-500 mt-1">
                        Le client peut bénéficier d'un remboursement selon les conditions définies.
                    </span>
                </span>
            </label>
        </div>

        <div class="rounded-lg border border-slate-200 dark:border-slate-700 p-4">
            <label class="flex items-center gap-3">
                <input type="checkbox"
                       name="is_active"
                       value="1"
                       {{ old('is_active', $ratePlan->is_active ?? true) ? 'checked' : '' }}
                       class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">

                <span>
                    <span class="block text-sm font-medium text-slate-800 dark:text-white">
                        Plan actif
                    </span>
                    <span class="block text-xs text-slate-500 mt-1">
                        Le plan pourra être utilisé pour configurer les tarifs des chambres.
                    </span>
                </span>
            </label>
        </div>

    </div>

</div>
