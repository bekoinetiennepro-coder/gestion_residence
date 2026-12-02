@extends('admin.layouts.app')

@section('title', 'Gestion des Chambres')
@section('page-title', 'Gestion des Chambres')

@section('content')
<div class="min-h-screen bg-gray-50 px-4 py-8 dark:bg-gray-950 sm:px-6 lg:px-8">
    <div class="mx-auto max-w-6xl">

        {{-- Navigation et en-tête --}}
        <div class="mb-8">
            <div class="mb-4 flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                <a href="{{ route('residences.rooms.index', $residence) }}" class="hover:text-indigo-600">
                    Chambres
                </a>
                <span>/</span>
                <span>{{ $room->name }}</span>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <h1 class="text-3xl font-bold tracking-tight text-gray-900 dark:text-white">
                            {{ $room->name }}
                        </h1>

                        @php
                            $statusLabels = [
                                'available' => 'Disponible',
                                'occupied' => 'Occupée',
                                'cleaning' => 'En nettoyage',
                                'maintenance' => 'En maintenance',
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

                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses[$room->status] ?? $statusClasses['inactive'] }}">
                            {{ $statusLabels[$room->status] ?? $room->status }}
                        </span>
                    </div>

                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                        Code chambre : {{ $room->code }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('residences.rooms.index', $residence) }}"
                       class="rounded-xl border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300">
                        Retour
                    </a>

                    <a href="{{ route('residences.rooms.edit', [$residence, $room]) }}"
                       class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Modifier la chambre
                    </a>
                </div>
            </div>
        </div>

        {{-- Informations principales --}}
        <div class="mb-6 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <p class="text-sm text-gray-500 dark:text-gray-400">Capacité totale</p>
                <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                    {{ $room->capacity }}
                    <span class="text-sm font-medium text-gray-400">personnes</span>
                </p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <p class="text-sm text-gray-500 dark:text-gray-400">Adultes maximum</p>
                <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                    {{ $room->max_adults }}
                </p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <p class="text-sm text-gray-500 dark:text-gray-400">Enfants maximum</p>
                <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                    {{ $room->max_children }}
                </p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <p class="text-sm text-gray-500 dark:text-gray-400">Superficie</p>
                <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">
                    {{ $room->area ? number_format((float) $room->area, 2, ',', ' ') : '—' }}
                    <span class="text-sm font-medium text-gray-400">m²</span>
                </p>
            </div>
        </div>

        {{-- Détails --}}
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

            <div class="space-y-6 lg:col-span-2">

                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <h2 class="mb-6 text-lg font-semibold text-gray-900 dark:text-white">
                        Informations de la chambre
                    </h2>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Nom</p>
                            <p class="mt-2 font-semibold text-gray-900 dark:text-white">{{ $room->name }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Code</p>
                            <p class="mt-2 font-semibold text-gray-900 dark:text-white">{{ $room->code }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Type de chambre</p>
                            <p class="mt-2 font-semibold text-gray-900 dark:text-white">
                                {{ $room->roomType?->name ?? 'Non défini' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Bâtiment</p>
                            <p class="mt-2 font-semibold text-gray-900 dark:text-white">
                                {{ $room->building?->name ?? 'Non défini' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">Étage</p>
                            <p class="mt-2 font-semibold text-gray-900 dark:text-white">
                                {{ $room->floor?->name ?? 'Non défini' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-400">État d'activation</p>
                            @if($room->is_active)
                                <span class="mt-2 inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400">
                                    Active
                                </span>
                            @else
                                <span class="mt-2 inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600 dark:bg-gray-800 dark:text-gray-400">
                                    Désactivée
                                </span>
                            @endif
                        </div>

                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                        Description
                    </h2>

                    @if($room->description)
                        <p class="whitespace-pre-line text-sm leading-7 text-gray-600 dark:text-gray-300">
                            {{ $room->description }}
                        </p>
                    @else
                        <p class="text-sm italic text-gray-400">
                            Aucune description renseignée.
                        </p>
                    @endif
                </div>

                {{-- Photos --}}
                
                
            <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                            Photos de la chambre
                        </h2>
                        <p class="mt-1 text-sm text-gray-400">
                            {{ $room->photos->count() }} photo(s) enregistrée(s)
                        </p>
                    </div>
                </div>

                <form action="{{ route('residences.rooms.photos.store', [$residence, $room]) }}"
                    method="POST"
                    enctype="multipart/form-data"
                    class="mb-6 rounded-xl border border-dashed border-gray-300 p-5 dark:border-gray-700">
                    @csrf

                    <label class="mb-2 block text-sm font-semibold text-gray-700 dark:text-gray-300">
                        Ajouter des photos
                    </label>

                    <input type="file"
                        name="photos[]"
                        id="roomPhotos"
                        accept="image/jpeg,image/png,image/webp"
                        multiple
                        required
                        class="block w-full text-sm text-gray-600 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100 dark:text-gray-300">

                    <p class="mt-2 text-xs text-gray-400">
                        10 photos maximum, 5 Mo par photo. Formats JPG, PNG et WEBP.
                    </p>

                    <div id="photoPreview" class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3"></div>

                    <button type="submit"
                            class="mt-5 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Ajouter les photos
                    </button>
                </form>

                @if($room->photos->count())
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        @foreach($room->photos as $photo)
                            <div class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700">
                                <div class="relative">
                                    <img src="{{ asset('storage/' . $photo->path) }}"
                                        alt="{{ $photo->caption ?: 'Photo de ' . $room->name }}"
                                        class="h-48 w-full object-cover">

                                    @if($photo->is_cover)
                                        <span class="absolute left-3 top-3 rounded-full bg-indigo-600 px-3 py-1 text-xs font-semibold text-white">
                                            Photo principale
                                        </span>
                                    @endif
                                </div>

                                <div class="space-y-3 p-4">
                                    <p class="text-sm text-gray-600 dark:text-gray-300">
                                        {{ $photo->caption ?: 'Aucune légende' }}
                                    </p>

                                    <div class="flex flex-wrap gap-2">
                                        @if(!$photo->is_cover)
                                            <form action="{{ route('residences.rooms.photos.cover', [$residence, $room, $photo]) }}"
                                                method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                        class="rounded-lg bg-indigo-50 px-3 py-2 text-xs font-semibold text-indigo-700 hover:bg-indigo-100 dark:bg-indigo-950/40 dark:text-indigo-400">
                                                    Définir comme couverture
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('residences.rooms.photos.destroy', [$residence, $room, $photo]) }}"
                                            method="POST"
                                            onsubmit="return confirm('Voulez-vous vraiment supprimer cette photo ?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="rounded-lg bg-rose-50 px-3 py-2 text-xs font-semibold text-rose-700 hover:bg-rose-100 dark:bg-rose-950/40 dark:text-rose-400">
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-gray-300 px-5 py-10 text-center dark:border-gray-700">
                        <p class="text-sm text-gray-400">
                            Aucune photo enregistrée pour cette chambre.
                        </p>
                    </div>
                @endif
            </div>

            @push('scripts')
            <script>
            document.addEventListener('DOMContentLoaded', function () {
                const input = document.getElementById('roomPhotos');
                const preview = document.getElementById('photoPreview');

                if (!input || !preview) {
                    return;
                }

                input.addEventListener('change', function () {
                    preview.innerHTML = '';

                    const files = Array.from(this.files);

                    if (files.length > 10) {
                        alert('Vous pouvez sélectionner 10 photos maximum.');
                        this.value = '';
                        return;
                    }

                    files.forEach(function (file) {
                        const imageUrl = URL.createObjectURL(file);
                        const container = document.createElement('div');
                        const image = document.createElement('img');

                        image.src = imageUrl;
                        image.alt = file.name;
                        image.className = 'h-28 w-full rounded-lg object-cover';

                        container.appendChild(image);
                        preview.appendChild(container);

                        image.onload = function () {
                            URL.revokeObjectURL(imageUrl);
                        };
                    });
                });
            });
            </script>
            @endpush


            {{-- Colonne latérale --}}
            <div class="space-y-6">

                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <h2 class="mb-5 text-lg font-semibold text-gray-900 dark:text-white">
                        Équipements
                    </h2>

                    @if($room->amenities->count())
                        <div class="space-y-3">
                            @foreach($room->amenities as $amenity)
                                <div class="flex items-center gap-3 text-sm text-gray-700 dark:text-gray-300">
                                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 dark:bg-indigo-950/40 dark:text-indigo-400">
                                        ✓
                                    </span>
                                    {{ $amenity->name }}
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-400">
                            Aucun équipement associé pour le moment.
                        </p>
                    @endif
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-800 dark:bg-gray-900">
                    <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                        Informations système
                    </h2>

                    <div class="space-y-4 text-sm">
                        <div>
                            <p class="text-xs text-gray-400">Identifiant</p>
                            <p class="mt-1 font-medium text-gray-700 dark:text-gray-300">#{{ $room->id }}</p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">Créée le</p>
                            <p class="mt-1 font-medium text-gray-700 dark:text-gray-300">
                                {{ $room->created_at?->format('d/m/Y à H:i') ?? '—' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-gray-400">Dernière modification</p>
                            <p class="mt-1 font-medium text-gray-700 dark:text-gray-300">
                                {{ $room->updated_at?->format('d/m/Y à H:i') ?? '—' }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
