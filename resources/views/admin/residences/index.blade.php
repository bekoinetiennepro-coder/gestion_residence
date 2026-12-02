
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">
                    Administration des résidences
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Consultez et gérez les demandes d'inscription des établissements.
                </p>
            </div>

            <span class="rounded-full bg-indigo-100 px-3 py-1 text-sm font-medium text-indigo-700">
                {{ $residences->total() }} établissement(s)
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Message de confirmation --}}
            @if (session('status'))
                <div class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Erreurs de validation --}}
            @if ($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Filtres --}}
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">
                <form method="GET"
                      action="{{ route('admin.residences.index') }}"
                      class="grid grid-cols-1 gap-4 md:grid-cols-4">

                    <div class="md:col-span-2">
                        <label for="search" class="mb-1 block text-sm font-medium text-gray-700">
                            Recherche
                        </label>

                        <input
                            type="text"
                            name="search"
                            id="search"
                            value="{{ request('search') }}"
                            placeholder="Nom, ville, propriétaire ou email..."
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label for="status" class="mb-1 block text-sm font-medium text-gray-700">
                            Statut
                        </label>

                        <select
                            name="status"
                            id="status"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">Tous les statuts</option>
                            <option value="draft" @selected(request('status') === 'draft')>
                                En attente
                            </option>
                            <option value="approved" @selected(request('status') === 'approved')>
                                Approuvées
                            </option>
                            <option value="rejected" @selected(request('status') === 'rejected')>
                                Refusées
                            </option>
                        </select>
                    </div>

                    <div class="flex items-end gap-2">
                        <button
                            type="submit"
                            class="flex-1 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700"
                        >
                            Filtrer
                        </button>

                        <a
                            href="{{ route('admin.residences.index') }}"
                            class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50"
                        >
                            Effacer
                        </a>
                    </div>
                </form>
            </div>

            {{-- Tableau --}}
            <div class="overflow-hidden rounded-xl bg-white shadow-sm ring-1 ring-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Établissement
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Propriétaire
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Localisation
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Statut
                                </th>

                                <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Inscription
                                </th>

                                <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">
                                    Action
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($residences as $residence)
                                <tr class="transition hover:bg-gray-50">

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="font-semibold text-gray-900">
                                            {{ $residence->name }}
                                        </div>
                                        <div class="mt-1 text-xs text-gray-500">
                                            {{ $residence->code }}
                                        </div>
                                        <div class="mt-1 text-xs text-gray-500">
                                            {{ ucfirst(str_replace('_', ' ', $residence->type)) }}
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $residence->owner?->name ?? 'Non renseigné' }}
                                        </div>
                                        <div class="mt-1 text-xs text-gray-500">
                                            {{ $residence->owner?->email ?? '—' }}
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                        {{ $residence->city }}
                                        @if ($residence->district)
                                            <div class="mt-1 text-xs text-gray-500">
                                                {{ $residence->district }}
                                            </div>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4">
                                        @if ($residence->status === 'draft')
                                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-800">
                                                En attente
                                            </span>
                                        @elseif ($residence->status === 'approved')
                                            <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                                                Approuvée
                                            </span>
                                        @elseif ($residence->status === 'rejected')
                                            <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-800">
                                                Refusée
                                            </span>
                                        @else
                                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                                                {{ $residence->status }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500">
                                        {{ $residence->created_at?->format('d/m/Y') }}
                                    </td>

                                    <td class="whitespace-nowrap px-6 py-4 text-right">
                                        <a
                                            href="{{ route('admin.residences.show', $residence) }}"
                                            class="inline-flex items-center rounded-lg bg-indigo-50 px-3 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-100"
                                        >
                                            Voir le dossier
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <div class="text-sm font-semibold text-gray-700">
                                            Aucune résidence trouvée
                                        </div>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Modifiez vos critères de recherche ou réessayez plus tard.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($residences->hasPages())
                    <div class="border-t border-gray-200 px-6 py-4">
                        {{ $residences->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
