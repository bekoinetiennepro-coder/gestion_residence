@extends('admin.layouts.app')

@section('title', 'Gestion des bâtiments')
@section('page-title', 'Gestion des bâtiments')

@section('content')

<div class="w-full min-w-0 space-y-6">

    {{-- EN-TÊTE --}}
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">

        <div class="min-w-0">
            <nav class="mb-2 flex flex-wrap items-center gap-2 text-xs sm:text-sm text-slate-500">
                <a href="{{ url('/admin') }}" class="hover:text-indigo-600">
                    Administration
                </a>
                <span>/</span>
                <span>Établissements</span>
                <span>/</span>
                <span class="font-semibold text-indigo-600">Bâtiments</span>
            </nav>

            <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">
                Gestion des bâtiments
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                {{ $residence->name }} — Organisez les bâtiments de votre établissement.
            </p>
        </div>

        <a href="{{ route('residences.buildings.create', $residence) }}"
           class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 sm:w-auto">
            <i class="fas fa-plus"></i>
            Nouveau bâtiment
        </a>
    </div>

    {{-- MESSAGES --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            <i class="fas fa-check-circle mt-0.5"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <div class="mb-2 font-semibold">
                Certaines erreurs doivent être corrigées :
            </div>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIQUES --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total bâtiments
                    </p>
                    <h3 class="mt-2 text-3xl font-bold text-slate-900">
                        {{ $buildings->total() }}
                    </h3>
                </div>
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <i class="fas fa-building text-xl"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Bâtiments actifs
                    </p>
                    <h3 class="mt-2 text-3xl font-bold text-slate-900">
                        {{ $residence->buildings()->where('is_active', true)->count() }}
                    </h3>
                </div>
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:col-span-2 xl:col-span-1">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Nombre d'étages déclarés
                    </p>
                    <h3 class="mt-2 text-3xl font-bold text-slate-900">
                        {{ $residence->buildings()->sum('number_of_floors') }}
                    </h3>
                </div>
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <i class="fas fa-layer-group text-xl"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- LISTE DES BÂTIMENTS --}}
    <div class="w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-1 border-b border-slate-200 p-5">
            <h2 class="text-lg font-bold text-slate-900">
                Liste des bâtiments
            </h2>
            <p class="text-sm text-slate-500">
                Consultez et gérez les bâtiments de cet établissement.
            </p>
        </div>

        @if($buildings->count())

            {{-- TABLEAU RESPONSIVE --}}
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[750px] text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">Bâtiment</th>
                            <th class="px-5 py-4 font-semibold">Code</th>
                            <th class="px-5 py-4 font-semibold">Étages</th>
                            <th class="px-5 py-4 font-semibold">Chambres</th>
                            <th class="px-5 py-4 font-semibold">Statut</th>
                            <th class="px-5 py-4 text-right font-semibold">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach($buildings as $building)

                            <tr class="transition hover:bg-slate-50">

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                            <i class="fas fa-building"></i>
                                        </div>

                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-slate-900">
                                                {{ $building->name }}
                                            </p>
                                            <p class="mt-1 text-xs text-slate-500">
                                                Créé le {{ $building->created_at->format('d/m/Y') }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-600">
                                    {{ $building->code }}
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $building->number_of_floors }}
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $building->rooms_count }}
                                </td>

                                <td class="px-5 py-4">
                                    @if($building->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Actif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                            <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                            Inactif
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        

                                        <a href="{{ route('residences.buildings.floors.index', [$residence, $building]) }}"
                                            class="flex h-9 items-center justify-center gap-2 rounded-lg bg-indigo-50 px-3 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100"
                                            title="Gérer les étages">
                                                <i class="fas fa-layer-group"></i>
                                            <span>Étages</span>
                                        </a>

                                        <a href="{{ route('residences.buildings.edit', [$residence, $building]) }}"
                                           class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600 transition hover:bg-amber-100"
                                           title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form method="POST"
                                              action="{{ route('residences.buildings.destroy', [$residence, $building]) }}"
                                              onsubmit="return confirm('Voulez-vous vraiment supprimer ce bâtiment ?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-red-600 transition hover:bg-red-100"
                                                    title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="border-t border-slate-200 p-5">
                {{ $buildings->links() }}
            </div>

        @else

            {{-- ÉTAT VIDE --}}
            <div class="px-5 py-16 text-center">

                <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-500">
                    <i class="fas fa-building text-3xl"></i>
                </div>

                <h3 class="text-lg font-bold text-slate-900">
                    Aucun bâtiment enregistré
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
                    Commencez par ajouter le premier bâtiment de votre établissement.
                </p>

                <a href="{{ route('residences.buildings.create', $residence) }}"
                   class="mt-6 inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">
                    <i class="fas fa-plus"></i>
                    Ajouter un bâtiment
                </a>

            </div>

        @endif

    </div>

</div>

@endsection
