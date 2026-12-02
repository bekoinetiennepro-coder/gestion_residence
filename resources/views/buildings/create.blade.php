@extends('admin.layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 dark:bg-slate-950 p-4 sm:p-6 lg:p-8">

    <div class="max-w-4xl mx-auto">

        <div class="mb-8">
            <a href="{{ route('residences.buildings.index', $residence) }}"
               class="text-sm text-indigo-600 hover:underline">
                <i class="fas fa-arrow-left mr-2"></i>
                Retour aux bâtiments
            </a>

            <h1 class="text-3xl font-bold text-slate-900 dark:text-white mt-4">
                Nouveau bâtiment
            </h1>

            <p class="text-slate-500 mt-2">
                Ajouter un bâtiment à {{ $residence->name }}.
            </p>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 sm:p-8">

            <div class="flex items-center gap-4 mb-8">
                <div class="w-12 h-12 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center">
                    <i class="fas fa-building text-xl"></i>
                </div>

                <div>
                    <h2 class="font-bold text-slate-900 dark:text-white">
                        Informations du bâtiment
                    </h2>
                    <p class="text-sm text-slate-500">
                        Les champs marqués d'un * sont obligatoires.
                    </p>
                </div>
            </div>

            @if($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 text-red-700">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('residences.buildings.store', $residence) }}"
                  method="POST">
                @include('buildings._form')
            </form>

        </div>
    </div>
</div>
@endsection
