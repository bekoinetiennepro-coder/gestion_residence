
@extends('admin.layouts.app')

@section('title', 'Plans tarifaires')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">
                Plans tarifaires
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Gestion des tarifs de {{ $residence->name }}
            </p>
        </div>

        <a href="{{ route('residences.rate-plans.create', $residence) }}"
           class="inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
            <i class="fas fa-plus mr-2"></i>
            Nouveau plan tarifaire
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
            <p class="text-sm text-slate-500">Total des plans</p>
            <p class="text-2xl font-bold mt-2">{{ $ratePlans->total() }}</p>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">Plans actifs</p>
            <p class="text-2xl font-bold mt-2 text-green-600">
                {{ $residence->ratePlans()->where('is_active', true)->count() }}
            </p>
        </div>

        <div class="bg-white dark:bg-slate-800 rounded-xl p-5 shadow-sm">
            <p class="text-sm text-slate-500">Tarifs configurés</p>
            <p class="text-2xl font-bold mt-2 text-indigo-600">
                {{ $residence->roomTypeRates()->count() }}
            </p>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 dark:bg-slate-700 text-slate-600 dark:text-slate-200 uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4">Plan tarifaire</th>
                        <th class="px-5 py-4">Code</th>
                        <th class="px-5 py-4">Tarifs associés</th>
                        <th class="px-5 py-4">Remboursement</th>
                        <th class="px-5 py-4">Statut</th>
                        <th class="px-5 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @forelse($ratePlans as $ratePlan)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50">
                            <td class="px-5 py-4 font-medium text-slate-800 dark:text-white">
                                {{ $ratePlan->name }}
                                @if($ratePlan->description)
                                    <p class="text-xs text-slate-500 mt-1">
                                        {{ $ratePlan->description }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-5 py-4">{{ $ratePlan->code }}</td>

                            <td class="px-5 py-4">
                                {{ $ratePlan->rates_count }}
                            </td>

                            <td class="px-5 py-4">
                                @if($ratePlan->is_refundable)
                                    <span class="px-2.5 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                        Remboursable
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs bg-orange-100 text-orange-700">
                                        Non remboursable
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                @if($ratePlan->is_active)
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
                                    <a href="{{ route('residences.rate-plans.edit', [$residence, $ratePlan]) }}"
                                       class="text-indigo-600 hover:text-indigo-800"
                                       title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('residences.rate-plans.destroy', [$residence, $ratePlan]) }}"
                                          onsubmit="return confirm('Confirmer la suppression de ce plan tarifaire ?')">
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
                                <i class="fas fa-tags text-3xl mb-3"></i>
                                <p>Aucun plan tarifaire enregistré.</p>
                                <p class="text-xs mt-1">
                                    Commence par créer ton premier plan tarifaire.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4">
            {{ $ratePlans->links() }}
        </div>
    </div>

</div>
@endsection
