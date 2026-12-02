
@extends('admin.layouts.app')

@section('title', 'Modifier le plan tarifaire')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div>
        <a href="{{ route('residences.rate-plans.index', $residence) }}"
           class="text-sm text-indigo-600 hover:text-indigo-800">
            <i class="fas fa-arrow-left mr-2"></i>Retour aux plans tarifaires
        </a>

        <h1 class="text-2xl font-bold text-slate-800 dark:text-white mt-4">
            Modifier le plan tarifaire
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            Modification du plan : {{ $ratePlan->name }}
        </p>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm p-6">

        <form method="POST"
              action="{{ route('residences.rate-plans.update', [$residence, $ratePlan]) }}"
              class="space-y-6">

            @csrf
            @method('PUT')

            @include('rate-plans._form')

            <div class="flex justify-end gap-3 pt-4 border-t border-slate-200 dark:border-slate-700">
                <a href="{{ route('residences.rate-plans.index', $residence) }}"
                   class="px-4 py-2.5 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-50">
                    Annuler
                </a>

                <button type="submit"
                        class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                    <i class="fas fa-save mr-2"></i>Enregistrer les modifications
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
