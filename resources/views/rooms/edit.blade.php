@extends('admin.layouts.app')

@section('title', 'Gestion des Chambres')
@section('page-title', 'Gestion des Chambres')


@section('content')
<div class="min-h-screen bg-gray-50 px-4 py-8 dark:bg-gray-950 sm:px-6 lg:px-8">

    <div class="mx-auto max-w-5xl">

        {{-- En-tête --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-2 flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                    <a href="{{ route('residences.rooms.index', $residence) }}" class="hover:text-indigo-600">
                        Chambres
                    </a>
                    <span>/</span>
                    <span>Modification</span>
                </div>

                <h1 class="text-2xl font-bold tracking-tight text-gray-900 dark:text-white sm:text-3xl">
                    Modifier la chambre
                </h1>

                <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                    Modifiez les informations de {{ $room->name }}.
                </p>
            </div>

            <a href="{{ route('residences.rooms.index', $residence) }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800">
                <span aria-hidden="true">←</span>
                Retour aux chambres
            </a>
        </div>

        {{-- Erreurs --}}
        @if($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 dark:border-red-900 dark:bg-red-950/30">
                <p class="font-semibold text-red-800 dark:text-red-300">
                    Certaines informations doivent être corrigées :
                </p>
                <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-700 dark:text-red-400">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('residences.rooms.update', [$residence, $room]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('rooms._form')

        </form>

    </div>
</div>
@endsection
