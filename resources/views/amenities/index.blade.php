
@extends('admin.layouts.app')

@section('title', 'Équipements')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
                Équipements
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Gestion des équipements de {{ $residence->name }}
            </p>
        </div>

        <a href="{{ route('residences.amenities.create', $residence) }}"
           class="inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
            <i class="fas fa-plus mr-2"></i>
            Nouvel équipement
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-lg bg-green-100 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 rounded-lg bg-red-100 text-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white dark:bg-slate-800 rounded-xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total des équipements</p>
            <p class="text-2xl font-bold mt-2">{{ $stats['total'] }}</p>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">Équipements actifs</p>
            <p class="text-2xl font-bold mt-2 text-green-600">
                {{ $stats['active'] }}
            </p>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">Équipements inactifs</p>
            <p class="text-2xl font-bold mt-2 text-red-600">
                {{ $stats['inactive'] }}
            </p>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm p-5">
        <form method="GET"
              action="{{ route('residences.amenities.index', $residence) }}"
              class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-2">Recherche</label>
                <input type="text"
                       name="search"
                       value="{{ $filters['search'] ?? '' }}"
                       placeholder="Nom ou code de l'équipement..."
                       class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Catégorie</label>
                <select name="category"
                        class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}"
                            @selected(($filters['category'] ?? '') === $category)>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Statut</label>
                <select name="status"
                        class="w-full rounded-lg border-slate-300 dark:border-slate-600 dark:bg-slate-700">
                    <option value="">Tous</option>
                    <option value="active" @selected(($filters['status'] ?? '') === 'active')>
                        Actif
                    </option>
                    <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>
                        Inactif
                    </option>
                </select>
            </div>

            <div class="md:col-span-4 flex justify-end gap-2">
                <a href="{{ route('residences.amenities.index', $residence) }}"
                   class="px-4 py-2 rounded-lg border hover:bg-slate-50 dark:hover:bg-slate-700">
                    Réinitialiser
                </a>

                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                    <i class="fas fa-search mr-1"></i> Filtrer
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 dark:bg-slate-700 text-slate-600 dark:text-slate-200 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">Équipement</th>
                        <th class="px-5 py-4">Code</th>
                        <th class="px-5 py-4">Catégorie</th>
                        <th class="px-5 py-4">Chambres associées</th>
                        <th class="px-5 py-4">Statut</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($amenities as $amenity)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50">

                            <td class="px-5 py-4 font-medium text-slate-800 dark:text-white">
                                @if($amenity->icon)
                                    <i class="{{ $amenity->icon }} mr-2 text-indigo-500"></i>
                                @else
                                    <i class="fas fa-check-circle mr-2 text-indigo-500"></i>
                                @endif
                                {{ $amenity->name }}
                            </td>

                            <td class="px-5 py-4">{{ $amenity->code }}</td>

                            <td class="px-5 py-4">
                                {{ $amenity->category ?: 'Non classé' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $amenity->rooms_count }}
                            </td>

                            <td class="px-5 py-4">
                                @if($amenity->is_active)
                                    <span class="px-2.5 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                        Actif
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs bg-red-100 text-red-700">
                                        Inactif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-3">

                                    <a href="{{ route('residences.amenities.edit', [$residence, $amenity]) }}"
                                       class="text-indigo-600 hover:text-indigo-800"
                                       title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('residences.amenities.destroy', [$residence, $amenity]) }}"
                                          onsubmit="return confirm('Confirmer la suppression de cet équipement ?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:text-red-800"
                                                title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-500">
                                <i class="fas fa-concierge-bell text-3xl mb-3"></i>
                                <p>Aucun équipement enregistré.</p>
                                <p class="text-xs mt-1">
                                    Commence par ajouter le premier équipement de ta résidence.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4">
            {{ $amenities->links() }}
        </div>
    </div>

</div>
@endsection
