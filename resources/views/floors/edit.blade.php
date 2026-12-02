@extends('admin.layouts.app')

@section('title', 'Modifier un étage')
@section('page-title', 'Modifier un étage')

@section('content')
<div class="mx-auto w-full max-w-4xl space-y-6">

    <div>
        <a href="{{ route('residences.buildings.floors.index', [$residence, $building]) }}"
           class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
            <i class="fas fa-arrow-left mr-2"></i>
            Retour aux étages
        </a>

        <h1 class="mt-4 text-2xl font-bold text-slate-900">
            Modifier l'étage
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            {{ $floor->name }} — {{ $building->name }}
        </p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">

        <form method="POST"
              action="{{ route('residences.buildings.floors.update', [$residence, $building, $floor]) }}">

            @csrf
            @method('PUT')

            @include('floors._form', [
                'floor' => $floor,
                'submitLabel' => 'Enregistrer les modifications'
            ])

        </form>

    </div>
</div>
@endsection
