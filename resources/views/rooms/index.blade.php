
@extends('admin.layouts.app')

@section('title', 'Gestion des Chambres')
@section('page-title', 'Gestion des Chambres')
@section('content')
<div class="min-h-screen bg-gray-50 px-4 py-8 dark:bg-gray-950 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-7xl">

        {{-- En-tête --}}
        <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="mb-2 text-sm font-medium text-indigo-600 dark:text-indigo-400">
                    GESTION DE L'ÉTABLISSEMENT
                </p>
                <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">
                    Chambres
                </h1>
                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                    Gérez les chambres, leur capacité et leur disponibilité.
                </p>
            </div>

            <a href="{{ route('residences.rooms.create', $residence) }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                <span class="text-lg">+</span>
                Ajouter une chambre
            </a>
        </div>

        {{-- Message de succès --}}
        @if(session('success'))
            <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800 dark:border-green-900 dark:bg-green-950/30 dark:text-green-300">
                <span class="text-lg">✓</span>
                {{ session('success') }}
            </div>
        @endif

        {{-- Statistiques --}}
        <div class="mb-8 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

            @php
                $statistics = [
                    ['label' => 'Total chambres', 'value' => $stats['total'], 'icon' => '▦', 'color' => 'indigo'],
                    ['label' => 'Disponibles', 'value' => $stats['available'], 'icon' => '✓', 'color' => 'emerald'],
                    ['label' => 'Occupées', 'value' => $stats['occupied'], 'icon' => '⌂', 'color' => 'blue'],
                    ['label' => 'En nettoyage', 'value' => $stats['cleaning'], 'icon' => '✧', 'color' => 'amber'],
                    ['label' => 'Maintenance', 'value' => $stats['maintenance'], 'icon' => '⚙', 'color' => 'rose'],
                ];
            @endphp

            @foreach($statistics as $stat)
                <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-500 dark:text-gray-400">
                            {{ $stat['label'] }}
                        </p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-{{ $stat['color'] }}-50 text-lg text-{{ $stat['color'] }}-600 dark:bg-{{ $stat['color'] }}-950/40 dark:text-{{ $stat['color'] }}-400">
                            {{ $stat['icon'] }}
                        </span>
                    </div>
                    <p class="mt-3 text-3xl font-bold text-gray-900 dark:text-white">
                        {{ $stat['value'] }}
                    </p>
                </div>
            @endforeach
        </div>

        {{-- Recherche et filtres --}}
        <div class="mb-6 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
            <form method="GET" action="{{ route('residences.rooms.index', $residence) }}"
                  class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">

                <div class="xl:col-span-1">
                    <label for="search" class="mb-2 block text-xs font-semibold uppercase tracking-wide text-gray-500">
                        Recherche
                    </label>
                    <input type="text" name="search" id="search"
                           value="{{ request('search') }}"
                           placeholder="Nom ou code de chambre..."
                           class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                </div>

                <div>
                    <label for="status" class="mb-2 block text-xs font-semibold uppercase tracking-wide text-gray-500">
                        Statut
                    </label>
                    <select name="status" id="status"
                            class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        <option value="">Tous les statuts</option>
                        <option value="available" @selected(request('status') === 'available')>Disponible</option>
                        <option value="occupied" @selected(request('status') === 'occupied')>Occupée</option>
                        <option value="cleaning" @selected(request('status') === 'cleaning')>En nettoyage</option>
                        <option value="maintenance" @selected(request('status') === 'maintenance')>Maintenance</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                    </select>
                </div>

                <div>
                    <label for="building_id" class="mb-2 block text-xs font-semibold uppercase tracking-wide text-gray-500">
                        Bâtiment
                    </label>
                    <select name="building_id" id="building_id"
                            class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        <option value="">Tous les bâtiments</option>
                        @foreach($buildings as $building)
                            <option value="{{ $building->id }}" @selected((string) request('building_id') === (string) $building->id)>
                                {{ $building->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="room_type_id" class="mb-2 block text-xs font-semibold uppercase tracking-wide text-gray-500">
                        Type de chambre
                    </label>
                    <select name="room_type_id" id="room_type_id"
                            class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm outline-none focus:border-indigo-500 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
                        <option value="">Tous les types</option>
                        @foreach($roomTypes as $type)
                            <option value="{{ $type->id }}" @selected((string) request('room_type_id') === (string) $type->id)>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-wrap gap-3 md:col-span-2 xl:col-span-4">
                    <button type="submit"
                            class="rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-gray-700 dark:bg-indigo-600 dark:hover:bg-indigo-500">
                        Appliquer les filtres
                    </button>

                    <a href="{{ route('residences.rooms.index', $residence) }}"
                       class="rounded-xl border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                        Réinitialiser
                    </a>
                </div>
            </form>
        </div>

        {{-- Tableau --}}
        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">

            <div class="flex flex-col gap-2 border-b border-gray-200 px-6 py-5 dark:border-gray-800 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-semibold text-gray-900 dark:text-white">Liste des chambres</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        {{ $rooms->total() }} chambre(s) trouvée(s)
                    </p>
                </div>
                <span class="text-xs text-gray-400">Affichage paginé</span>
            </div>

            @if($rooms->count())
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500 dark:bg-gray-800/70 dark:text-gray-400">
                            <tr>
                                <th class="px-6 py-4">Chambre</th>
                                <th class="px-6 py-4">Type</th>
                                <th class="px-6 py-4">Emplacement</th>
                                <th class="px-6 py-4">Capacité</th>
                                <th class="px-6 py-4">Statut</th>
                                <th class="px-6 py-4">État</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @foreach($rooms as $room)
                                @php
                                    $statusLabels = [
                                        'available' => 'Disponible',
                                        'occupied' => 'Occupée',
                                        'cleaning' => 'Nettoyage',
                                        'maintenance' => 'Maintenance',
                                        'inactive' => 'Inactive',
                                    ];

                                    $statusClasses = [
                                        'available' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400',
                                        'occupied' => 'bg-blue-50 text-blue-700 dark:bg-blue-950/40 dark:text-blue-400',
                                        'cleaning' => 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-400',
                                        'maintenance' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-400',
                                        'inactive' => 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400',
                                    ];
                                @endphp

                                <tr class="transition hover:bg-gray-50/80 dark:hover:bg-gray-800/40">
                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-gray-900 dark:text-white">
                                            {{ $room->name }}
                                        </div>
                                        <div class="mt-1 text-xs text-gray-500">
                                            Code : {{ $room->code }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="font-medium text-gray-700 dark:text-gray-300">
                                            {{ $room->roomType?->name ?? 'Non défini' }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                        <div>{{ $room->building?->name ?? 'Sans bâtiment' }}</div>
                                        @if($room->floor)
                                            <div class="mt-1 text-xs text-gray-400">{{ $room->floor->name }}</div>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                        <div class="font-medium">{{ $room->capacity }} personne(s)</div>
                                        <div class="mt-1 text-xs text-gray-400">
                                            {{ $room->max_adults }} adulte(s), {{ $room->max_children }} enfant(s)
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses[$room->status] ?? $statusClasses['inactive'] }}">
                                            {{ $statusLabels[$room->status] ?? $room->status }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        @if($room->is_active)
                                            <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">Active</span>
                                        @else
                                            <span class="text-xs font-semibold text-gray-400">Désactivée</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('residences.rooms.show', [$residence, $room]) }}"
                                               title="Voir les détails"
                                               class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-600 transition hover:border-indigo-300 hover:text-indigo-600 dark:border-gray-700 dark:text-gray-300">
                                                Voir
                                            </a>

                                            <a href="{{ route('residences.rooms.edit', [$residence, $room]) }}"
                                               title="Modifier"
                                               class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-indigo-600 transition hover:bg-indigo-50 dark:border-gray-700 dark:hover:bg-indigo-950/30">
                                                Modifier
                                            </a>

                                            <form action="{{ route('residences.rooms.destroy', [$residence, $room]) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Voulez-vous vraiment supprimer cette chambre ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50 dark:border-gray-700 dark:hover:bg-red-950/30">
                                                    Supprimer
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-gray-200 px-6 py-4 dark:border-gray-800">
                    {{ $rooms->links() }}
                </div>
            @else
                <div class="px-6 py-16 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-indigo-50 text-3xl text-indigo-600 dark:bg-indigo-950/40 dark:text-indigo-400">
                        ▦
                    </div>
                    <h3 class="mt-5 text-lg font-semibold text-gray-900 dark:text-white">
                        Aucune chambre trouvée
                    </h3>
                    <p class="mx-auto mt-2 max-w-md text-sm text-gray-500 dark:text-gray-400">
                        Cet établissement ne possède pas encore de chambre correspondant à votre recherche.
                    </p>
                    <a href="{{ route('residences.rooms.create', $residence) }}"
                       class="mt-6 inline-flex rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Ajouter la première chambre
                    </a>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
