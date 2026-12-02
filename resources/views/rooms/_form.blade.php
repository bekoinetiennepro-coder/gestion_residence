
@php
    $isEdit = isset($room);
@endphp

<div class="space-y-6">

    {{-- Informations générales --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Informations générales</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Renseignez les informations principales de la chambre.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

            <div>
                <label for="name" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Nom de la chambre *
                </label>
                <input type="text" name="name" id="name"
                    value="{{ old('name', $room->name ?? '') }}"
                    placeholder="Ex : Chambre 101, Suite présidentielle"
                    required
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="code" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Code de la chambre *
                </label>
                <input type="text" name="code" id="code"
                    value="{{ old('code', $room->code ?? '') }}"
                    placeholder="Ex : CH-101"
                    required
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm uppercase outline-none transition focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                @error('code') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="room_type_id" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Type de chambre *
                </label>
                <select name="room_type_id" id="room_type_id" required
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                    <option value="">Sélectionner un type</option>
                    @foreach($roomTypes as $type)
                        <option value="{{ $type->id }}"
                            @selected(old('room_type_id', $room->room_type_id ?? '') == $type->id)>
                            {{ $type->name }} ({{ $type->code }})
                        </option>
                    @endforeach
                </select>
                @error('room_type_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="building_id" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Bâtiment
                </label>
                <select name="building_id" id="building_id"
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                    <option value="">Aucun bâtiment</option>
                    @foreach($buildings as $building)
                        <option value="{{ $building->id }}"
                            @selected(old('building_id', $room->building_id ?? '') == $building->id)>
                            {{ $building->name }}
                        </option>
                    @endforeach
                </select>
                @error('building_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="floor_id" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Étage
                </label>
                <select name="floor_id" id="floor_id"
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                    <option value="">Aucun étage</option>
                    @foreach($buildings as $building)
                        @foreach($building->floors as $floor)
                            <option value="{{ $floor->id }}"
                                data-building="{{ $building->id }}"
                                @selected(old('floor_id', $room->floor_id ?? '') == $floor->id)>
                                {{ $building->name }} — {{ $floor->name }}
                            </option>
                        @endforeach
                    @endforeach
                </select>
                @error('floor_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="area" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Superficie (m²)
                </label>
                <input type="number" name="area" id="area" min="0" step="0.01"
                    value="{{ old('area', $room->area ?? '') }}"
                    placeholder="Ex : 25.50"
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                @error('area') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label for="description" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Description
                </label>
                <textarea name="description" id="description" rows="3"
                    placeholder="Décrivez les caractéristiques de la chambre..."
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">{{ old('description', $room->description ?? '') }}</textarea>
                @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    {{-- Capacité --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
        <h3 class="mb-5 text-lg font-semibold text-gray-900 dark:text-white">Capacité d'accueil</h3>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
            <div>
                <label for="capacity" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Capacité totale *
                </label>
                <input type="number" name="capacity" id="capacity" min="1" max="100"
                    value="{{ old('capacity', $room->capacity ?? 2) }}" required
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                @error('capacity') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="max_adults" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Nombre maximum d'adultes *
                </label>
                <input type="number" name="max_adults" id="max_adults" min="0" max="100"
                    value="{{ old('max_adults', $room->max_adults ?? 2) }}" required
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                @error('max_adults') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="max_children" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Nombre maximum d'enfants *
                </label>
                <input type="number" name="max_children" id="max_children" min="0" max="100"
                    value="{{ old('max_children', $room->max_children ?? 0) }}" required
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                @error('max_children') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>


{{-- Équipements de la chambre --}}
<div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
    <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
            Équipements et commodités
        </h3>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
            Sélectionnez les équipements disponibles dans cette chambre.
        </p>
    </div>

    @if($amenities->isNotEmpty())
        @php
            $selectedAmenities = old(
                'amenities',
                isset($room) ? $room->amenities->pluck('id')->all() : []
            );
        @endphp

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($amenities as $amenity)
                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-gray-200 p-4 transition hover:border-indigo-300 hover:bg-indigo-50/50 dark:border-gray-700 dark:hover:bg-gray-800">
                    <input
                        type="checkbox"
                        name="amenities[]"
                        value="{{ $amenity->id }}"
                        @checked(in_array($amenity->id, $selectedAmenities))
                        class="h-5 w-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                    >

                    <span class="flex min-w-0 items-center gap-3">
                        <i class="{{ $amenity->icon ?: 'fas fa-check-circle' }} text-lg text-indigo-600"></i>
                        <span class="min-w-0">
                            <span class="block text-sm font-semibold text-gray-800 dark:text-gray-200">
                                {{ $amenity->name }}
                            </span>
                            @if($amenity->category)
                                <span class="block text-xs text-gray-500 dark:text-gray-400">
                                    {{ $amenity->category }}
                                </span>
                            @endif
                        </span>
                    </span>
                </label>
            @endforeach
        </div>

        @error('amenities')
            <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
        @enderror

        @error('amenities.*')
            <p class="mt-3 text-sm text-red-600">{{ $message }}</p>
        @enderror
    @else
        <div class="rounded-xl border border-dashed border-gray-300 p-6 text-center dark:border-gray-600">
            <i class="fas fa-concierge-bell mb-3 text-3xl text-gray-400"></i>
            <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                Aucun équipement disponible.
            </p>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Créez d'abord vos équipements dans le menu Équipements.
            </p>
            <a href="{{ route('residences.amenities.index', $residence) }}"
               class="mt-3 inline-flex text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                Gérer les équipements →
            </a>
        </div>
    @endif
</div>


@if(!$isEdit)
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
        <div class="mb-5">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                Photos de la chambre
            </h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Ajoutez des photos pour présenter votre chambre aux futurs clients.
            </p>
        </div>

        <label for="photos" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
            Sélectionner les photos
        </label>

        <input
            type="file"
            name="photos[]"
            id="photos"
            accept="image/jpeg,image/png,image/webp"
            multiple
            class="block w-full cursor-pointer rounded-xl border border-gray-300 bg-gray-50 text-sm text-gray-700 file:mr-4 file:border-0 file:bg-indigo-600 file:px-4 file:py-3 file:font-semibold file:text-white hover:file:bg-indigo-700 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300"
        >

        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
            Formats acceptés : JPG, JPEG, PNG et WEBP. Maximum 10 photos, 5 Mo par photo.
        </p>

        @error('photos')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror

        @error('photos.*')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <div id="photo-preview" class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4"></div>
    </div>
@endif



    {{-- État et disponibilité --}}
    <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">
        <h3 class="mb-5 text-lg font-semibold text-gray-900 dark:text-white">État de la chambre</h3>

        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label for="status" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Statut *
                </label>
                <select name="status" id="status" required
                    class="w-full rounded-xl border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-900 outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 dark:border-gray-600 dark:bg-gray-800 dark:text-white">
                    @foreach([
                        'available' => 'Disponible',
                        'occupied' => 'Occupée',
                        'cleaning' => 'En nettoyage',
                        'maintenance' => 'En maintenance',
                        'inactive' => 'Inactive',
                    ] as $value => $label)
                        <option value="{{ $value }}"
                            @selected(old('status', $room->status ?? 'available') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex items-center pt-8">
                <label class="inline-flex cursor-pointer items-center gap-3">
                    <input type="checkbox" name="is_active" value="1"
                        @checked(old('is_active', $room->is_active ?? true))
                        class="h-5 w-5 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                        Chambre active
                    </span>
                </label>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
        <a href="{{ route('residences.rooms.index', $residence) }}"
            class="rounded-xl border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-700 transition hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-800">
            Annuler
        </a>

        <button type="submit"
            class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            {{ $isEdit ? 'Enregistrer les modifications' : 'Créer la chambre' }}
        </button>
    </div>

</div>


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const buildingSelect = document.getElementById('building_id');
    const floorSelect = document.getElementById('floor_id');

    if (buildingSelect && floorSelect) {
        function filterFloors() {
            const buildingId = buildingSelect.value;
            const selectedFloor = floorSelect.value;

            Array.from(floorSelect.options).forEach(option => {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }

                const visible = option.dataset.building === buildingId && buildingId !== '';
                option.hidden = !visible;

                if (!visible && option.value === selectedFloor) {
                    floorSelect.value = '';
                }
            });
        }

        buildingSelect.addEventListener('change', filterFloors);
        filterFloors();
    }

    const photoInput = document.getElementById('photos');
    const photoPreview = document.getElementById('photo-preview');

    if (photoInput && photoPreview) {
        photoInput.addEventListener('change', function () {
            photoPreview.innerHTML = '';

            const files = Array.from(this.files);

            if (files.length > 10) {
                alert('Vous pouvez sélectionner 10 photos maximum.');
                this.value = '';
                return;
            }

            files.forEach((file, index) => {
                const wrapper = document.createElement('div');
                wrapper.className = 'relative overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700';

                const image = document.createElement('img');
                image.src = URL.createObjectURL(file);
                image.alt = 'Photo ' + (index + 1);
                image.className = 'h-32 w-full object-cover';

                const label = document.createElement('div');
                label.className = 'bg-gray-50 px-2 py-2 text-xs text-gray-600 dark:bg-gray-800 dark:text-gray-300';
                label.textContent = index === 0 ? 'Photo principale' : 'Photo ' + (index + 1);

                wrapper.appendChild(image);
                wrapper.appendChild(label);
                photoPreview.appendChild(wrapper);
            });
        });
    }
});
</script>
@endpush
