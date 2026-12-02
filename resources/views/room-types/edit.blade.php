@extends('admin.layouts.app')

@section('title', 'Modifier le type de chambre')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div>
        <a href="{{ route('residences.room-types.index', $residence) }}"
           class="text-sm text-indigo-600 hover:underline">
            <i class="fas fa-arrow-left mr-1"></i> Retour aux types de chambres
        </a>

        <h1 class="text-2xl font-bold text-slate-800 dark:text-white mt-3">
            Modifier le type de chambre
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            {{ $roomType->name }}
        </p>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm p-6">
        <form method="POST"
              action="{{ route('residences.room-types.update', [$residence, $roomType]) }}">
            @method('PUT')

            @include('room-types._form', [
                'roomType' => $roomType,
                'submitLabel' => 'Enregistrer les modifications'
            ])
        </form>
    </div>

</div>
@endsection
