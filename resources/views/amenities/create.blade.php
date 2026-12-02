
@extends('admin.layouts.app')

@section('title', 'Nouvel équipement')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div>
        <a href="{{ route('residences.amenities.index', $residence) }}"
           class="text-sm text-indigo-600 hover:underline">
            <i class="fas fa-arrow-left mr-1"></i> Retour aux équipements
        </a>

        <h1 class="text-2xl font-bold text-slate-800 dark:text-white mt-3">
            Nouvel équipement
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            Ajouter un équipement à {{ $residence->name }}.
        </p>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm p-6">
        <form method="POST"
              action="{{ route('residences.amenities.store', $residence) }}">
            @include('amenities._form', [
                'submitLabel' => 'Créer l’équipement'
            ])
        </form>
    </div>

</div>
@endsection
