<?php

namespace App\Http\Controllers;

use App\Models\Residence;
use App\Models\Room;
use App\Models\Building;
use App\Models\Floor;
use App\Models\RoomType;
use App\Services\ResidenceAccessService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use App\Models\RoomPhoto;
use Illuminate\Support\Facades\Storage;
use Throwable;

class RoomController extends Controller
{
    public function __construct(
        private ResidenceAccessService $accessService
    ) {}

    /**
     * Vérifier les droits d'accès à la résidence.
     */
    private function checkResidenceAccess(
        Request $request,
        Residence $residence
    ): void {
        $user = $request->user();

        if (!$user) {
            abort(401, 'Vous devez être connecté.');
        }

        $this->accessService->authorizeAccess($user, $residence);
    }

    /**
     * Liste des chambres avec recherche et filtres.
     */
    public function index(Request $request, Residence $residence)
    {
        $this->checkResidenceAccess($request, $residence);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => [
                'nullable',
                Rule::in([
                    'available',
                    'occupied',
                    'cleaning',
                    'maintenance',
                    'inactive',
                ]),
            ],
            'building_id' => [
                'nullable',
                'integer',
                Rule::exists('buildings', 'id')
                    ->where('residence_id', $residence->id),
            ],
            'room_type_id' => [
                'nullable',
                'integer',
                Rule::exists('room_types', 'id')
                    ->where('residence_id', $residence->id),
            ],
        ]);

        $query = $residence->rooms()
            ->with(['building', 'floor', 'roomType']);

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('code', 'ILIKE', "%{$search}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['building_id'])) {
            $query->where('building_id', $filters['building_id']);
        }

        if (!empty($filters['room_type_id'])) {
            $query->where('room_type_id', $filters['room_type_id']);
        }

        $rooms = $query
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'total' => $residence->rooms()->count(),
            'available' => $residence->rooms()
                ->where('status', 'available')->count(),
            'occupied' => $residence->rooms()
                ->where('status', 'occupied')->count(),
            'maintenance' => $residence->rooms()
                ->where('status', 'maintenance')->count(),
            'cleaning' => $residence->rooms()
                ->where('status', 'cleaning')->count(),
        ];

        $buildings = $residence->buildings()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $roomTypes = $residence->roomTypes()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('rooms.index', compact(
            'residence',
            'rooms',
            'stats',
            'buildings',
            'roomTypes',
            'filters'
        ));
    }

    /**
     * Formulaire de création.
     */
    public function create(Request $request, Residence $residence)
    {
        $this->checkResidenceAccess($request, $residence);

        $buildings = $residence->buildings()
            ->where('is_active', true)
            ->with(['floors' => fn ($q) => $q
                ->where('is_active', true)
                ->orderBy('level_number')])
            ->orderBy('name')
            ->get();

        $roomTypes = $residence->roomTypes()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $amenities = $residence->amenities()
            ->where('is_active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('rooms.create', compact(
            'residence',
            'buildings',
            'roomTypes',
            'amenities'
        ));
    }

    /**
     * Enregistrer une nouvelle chambre.
     */
    
    public function store(Request $request, Residence $residence)
    {
        $this->checkResidenceAccess($request, $residence);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rooms', 'code')
                    ->where('residence_id', $residence->id),
            ],
            'building_id' => [
                'nullable',
                'integer',
                Rule::exists('buildings', 'id')
                    ->where('residence_id', $residence->id)
                    ->where('is_active', true),
            ],
            'floor_id' => [
                'nullable',
                'integer',
                Rule::exists('floors', 'id')
                    ->where('residence_id', $residence->id)
                    ->where('building_id', $request->input('building_id'))
                    ->where('is_active', true),
            ],
            'room_type_id' => [
                'required',
                'integer',
                Rule::exists('room_types', 'id')
                    ->where('residence_id', $residence->id)
                    ->where('is_active', true),
            ],
            'amenities' => ['nullable', 'array'],
            'amenities.*' => [
                'integer',
                Rule::exists('amenities', 'id')
                    ->where('residence_id', $residence->id)
                    ->where('is_active', true),
            ],
            'description' => ['nullable', 'string', 'max:5000'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'max_adults' => ['required', 'integer', 'min:1', 'lte:capacity'],
            'max_children' => ['required', 'integer', 'min:0', 'lte:capacity'],
            'area' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'status' => [
                'required',
                Rule::in([
                    'available',
                    'occupied',
                    'cleaning',
                    'maintenance',
                    'inactive',
                ]),
            ],
            'is_active' => ['nullable', 'boolean'],
            'photos' => ['nullable', 'array', 'max:10'],
            'photos.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'captions' => ['nullable', 'array', 'max:10'],
            'captions.*' => ['nullable', 'string', 'max:180'],
        ]);

        if (
            $validated['max_adults'] + $validated['max_children']
            > $validated['capacity']
        ) {
            throw ValidationException::withMessages([
                'capacity' => 'La somme des adultes et des enfants ne peut pas dépasser la capacité totale.',
            ]);
        }

        if (!empty($validated['floor_id']) && empty($validated['building_id'])) {
            throw ValidationException::withMessages([
                'building_id' => 'Vous devez sélectionner un bâtiment pour choisir un étage.',
            ]);
        }

        $storedPaths = [];

        try {
            $room = DB::transaction(function () use (
                $residence,
                $validated,
                &$storedPaths
            ) {
                $room = $residence->rooms()->create([
                    'name' => $validated['name'],
                    'code' => $validated['code'],
                    'building_id' => $validated['building_id'] ?? null,
                    'floor_id' => $validated['floor_id'] ?? null,
                    'room_type_id' => $validated['room_type_id'],
                    'description' => $validated['description'] ?? null,
                    'capacity' => $validated['capacity'],
                    'max_adults' => $validated['max_adults'],
                    'max_children' => $validated['max_children'],
                    'area' => $validated['area'] ?? null,
                    'status' => $validated['status'],
                    'is_active' => request()->boolean('is_active'),
                ]);

                $room->amenities()->syncWithPivotValues(
                    $validated['amenities'] ?? [],
                    ['residence_id' => $residence->id]
                );

                foreach ($validated['photos'] ?? [] as $index => $file) {
                    $path = $file->store(
                        'rooms/' . $room->id,
                        'public'
                    );

                    if (!$path) {
                        throw new \RuntimeException(
                            'Impossible d’enregistrer une photo.'
                        );
                    }

                    $storedPaths[] = $path;

                    RoomPhoto::create([
                        'residence_id' => $residence->id,
                        'room_id' => $room->id,
                        'path' => $path,
                        'caption' => $validated['captions'][$index] ?? null,
                        'is_cover' => $index === 0,
                        'position' => $index + 1,
                    ]);
                }

                return $room;
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);

            throw $exception;
        }

        return redirect()
            ->route('residences.rooms.show', [$residence, $room])
            ->with('success', 'Chambre créée avec succès.');
    }

    /**
     * Afficher la fiche détaillée d'une chambre.
     */
    public function show(
        Request $request,
        Residence $residence,
        int $room
    ) {
        $this->checkResidenceAccess($request, $residence);

        $room = $residence->rooms()
            ->with([
                'building',
                'floor',
                'roomType',
                'photos',
                'amenities',
                'photos' => function ($query) {
                $query->orderByDesc('is_cover')
                    ->orderBy('position')
                    ->orderBy('id');
            },
            ])
            ->findOrFail($room);

        return view('rooms.show', compact(
            'residence',
            'room'
        ));
    }

    /**
     * Formulaire de modification.
     */
    public function edit(
        Request $request,
        Residence $residence,
        int $room
    ) {
        $this->checkResidenceAccess($request, $residence);

        $room = $residence->rooms()->findOrFail($room);

        $buildings = $residence->buildings()
            ->where('is_active', true)
            ->with(['floors' => fn ($q) => $q
                ->where('is_active', true)
                ->orderBy('level_number')])
            ->orderBy('name')
            ->get();

        $roomTypes = $residence->roomTypes()
            ->where(function ($q) use ($room) {
                $q->where('is_active', true)
                    ->orWhere('id', $room->room_type_id);
            })
            ->orderBy('name')
            ->get();


        $selectedAmenityIds = $room->amenities()
            ->pluck('amenities.id')
            ->all();

        $amenities = $residence->amenities()
            ->where(function ($query) use ($selectedAmenityIds) {
                $query->where('is_active', true);

                if (!empty($selectedAmenityIds)) {
                    $query->orWhereIn('id', $selectedAmenityIds);
                }
            })
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('rooms.edit', compact(
            'residence',
            'room',
            'buildings',
            'roomTypes',
            'amenities'
            
        ));
    }

    /**
     * Mettre à jour une chambre.
     */
    public function update(
        Request $request,
        Residence $residence,
        int $room
    ) {
        $this->checkResidenceAccess($request, $residence);

        $room = $residence->rooms()->findOrFail($room);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rooms', 'code')
                    ->where('residence_id', $residence->id)
                    ->ignore($room->id),
            ],

            'building_id' => [
                'nullable',
                'integer',
                Rule::exists('buildings', 'id')
                    ->where('residence_id', $residence->id)
                    ->where('is_active', true),
            ],

            'floor_id' => [
                'nullable',
                'integer',
                Rule::exists('floors', 'id')
                    ->where('residence_id', $residence->id)
                    ->where('building_id', $request->input('building_id'))
                    ->where('is_active', true),
            ],

            'room_type_id' => [
                'required',
                'integer',
                Rule::exists('room_types', 'id')
                    ->where('residence_id', $residence->id),
            ],

            'description' => ['nullable', 'string', 'max:5000'],
            'capacity' => ['required', 'integer', 'min:1', 'max:100'],
            'max_adults' => ['required', 'integer', 'min:1', 'lte:capacity'],
            'max_children' => ['required', 'integer', 'min:0', 'lte:capacity'],
            'area' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],

            'status' => [
                'required',
                Rule::in([
                    'available',
                    'occupied',
                    'cleaning',
                    'maintenance',
                    'inactive',
                ]),
            ],

            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($validated['max_adults'] + $validated['max_children'] > $validated['capacity']) {
            throw ValidationException::withMessages([
                'capacity' => 'La somme des adultes et des enfants ne peut pas dépasser la capacité totale.',
            ]);
        }

        DB::transaction(function () use ($room, $residence, $validated, $request) {
            $room->update([
                'name' => $validated['name'],
                'code' => $validated['code'],
                'building_id' => $validated['building_id'] ?? null,
                'floor_id' => $validated['floor_id'] ?? null,
                'room_type_id' => $validated['room_type_id'],
                'description' => $validated['description'] ?? null,
                'capacity' => $validated['capacity'],
                'max_adults' => $validated['max_adults'],
                'max_children' => $validated['max_children'],
                'area' => $validated['area'] ?? null,
                'status' => $validated['status'],
                'is_active' => $request->boolean('is_active'),
            ]);

            $room->amenities()->syncWithPivotValues(
                $validated['amenities'] ?? [],
                ['residence_id' => $residence->id]
            );
        });

        return redirect()
            ->route('residences.rooms.index', $residence)
            ->with('success', 'Chambre modifiée avec succès.');
    }

    /**
     * Supprimer une chambre (suppression logique).
     */
    public function destroy(
        Request $request,
        Residence $residence,
        int $room
    ) {
        $this->checkResidenceAccess($request, $residence);

        $room = $residence->rooms()->findOrFail($room);

        $room->delete();

        return redirect()
            ->route('residences.rooms.index', $residence)
            ->with('success', 'Chambre supprimée avec succès.');
    }
}
