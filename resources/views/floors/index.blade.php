@extends('admin.layouts.app')

@section('title', 'Gestion des étages')
@section('page-title', 'Gestion des étages')

@section('content')
<div class="w-full min-w-0 space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <nav class="mb-2 flex flex-wrap items-center gap-2 text-sm text-slate-500">
                <a href="{{ url('/admin') }}" class="hover:text-indigo-600">Administration</a>
                <span>/</span>
                <span>Bâtiments</span>
                <span>/</span>
                <span class="font-semibold text-indigo-600">Étages</span>
            </nav>

            <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">
                Gestion des étages
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                {{ $residence->name }} — {{ $building->name }}
            </p>
        </div>

        <a href="{{ route('residences.buildings.floors.create', [$residence, $building]) }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-700">
            <i class="fas fa-plus"></i>
            Nouvel étage
        </a>
    </div>

    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total des étages</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">
                {{ $floors->total() }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Étages actifs</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">
                {{ $building->floors()->where('is_active', true)->count() }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Chambres rattachées</p>
            <p class="mt-2 text-3xl font-bold text-indigo-600">
                {{ $building->rooms()->count() }}
            </p>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 p-5">
            <h2 class="text-lg font-bold text-slate-900">Liste des étages</h2>
            <p class="mt-1 text-sm text-slate-500">
                Bâtiment : {{ $building->name }} ({{ $building->code }})
            </p>
        </div>

        @if($floors->count())
            <div class="w-full overflow-x-auto">
                <table class="w-full min-w-[700px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-4">Étage</th>
                            <th class="px-5 py-4">Code</th>
                            <th class="px-5 py-4">Niveau</th>
                            <th class="px-5 py-4">Chambres</th>
                            <th class="px-5 py-4">Statut</th>
                            <th class="px-5 py-4 text-right">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach($floors as $floor)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-4 font-semibold text-slate-900">
                                    {{ $floor->name }}
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $floor->code }}
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $floor->level_number }}
                                </td>

                                <td class="px-5 py-4 text-slate-600">
                                    {{ $floor->rooms_count }}
                                </td>

                                <td class="px-5 py-4">
                                    @if($floor->is_active)
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            Actif
                                        </span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                            Inactif
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('residences.buildings.floors.edit', [$residence, $building, $floor]) }}"
                                           class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100"
                                           title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form method="POST"
                                              action="{{ route('residences.buildings.floors.destroy', [$residence, $building, $floor]) }}"
                                              onsubmit="return confirm('Voulez-vous vraiment supprimer cet étage ?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-red-600 hover:bg-red-100"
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

            <div class="border-t border-slate-200 p-5">
                {{ $floors->links() }}
            </div>
        @else
            <div class="px-5 py-16 text-center">
                <div class="mx-auto mb-5 flex h-20 w-20 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-500">
                    <i class="fas fa-layer-group text-3xl"></i>
                </div>

                <h3 class="text-lg font-bold text-slate-900">
                    Aucun étage enregistré
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Ajoutez le premier étage de ce bâtiment.
                </p>

                <a href="{{ route('residences.buildings.floors.create', [$residence, $building]) }}"
                   class="mt-6 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 font-semibold text-white hover:bg-indigo-700">
                    <i class="fas fa-plus"></i>
                    Ajouter un étage
                </a>
            </div>
        @endif
    </div>

</div>
@endsection
