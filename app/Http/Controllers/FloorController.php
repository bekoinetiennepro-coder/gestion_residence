<?php

namespace App\Http\Controllers;

use App\Models\Residence;
use App\Models\Floor;
use App\Services\ResidenceAccessService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class FloorController extends Controller
{
    public function __construct(
        private ResidenceAccessService $accessService
    ) {}

    /**
     * Vérifier l'accès à l'établissement.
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
     * Liste des étages d'un bâtiment.
     */
    public function index(
        Request $request,
        Residence $residence,
        int $building
    ) {
        $this->checkResidenceAccess($request, $residence);

        $building = $residence->buildings()
            ->findOrFail($building);

        $floors = $building->floors()
            ->withCount('rooms')
            ->orderBy('level_number')
            ->paginate(10);

        return view('floors.index', compact(
            'residence',
            'building',
            'floors'
        ));
    }

    /**
     * Formulaire de création.
     */
    public function create(
        Request $request,
        Residence $residence,
        int $building
    ) {
        $this->checkResidenceAccess($request, $residence);

        $building = $residence->buildings()
            ->findOrFail($building);

        return view('floors.create', compact(
            'residence',
            'building'
        ));
    }

    /**
     * Enregistrer un étage.
     */
    public function store(
        Request $request,
        Residence $residence,
        int $building
    ) {
        $this->checkResidenceAccess($request, $residence);

        $building = $residence->buildings()
            ->findOrFail($building);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('floors', 'code')
                    ->where('building_id', $building->id),
            ],

            'level_number' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],

            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        Floor::create([
            'residence_id' => $residence->id,
            'building_id' => $building->id,
            'name' => $validated['name'],
            'code' => $validated['code'],
            'level_number' => $validated['level_number'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('residences.buildings.floors.index', [
                $residence,
                $building,
            ])
            ->with('success', 'Étage créé avec succès.');
    }

    /**
     * Formulaire de modification.
     */
    public function edit(
        Request $request,
        Residence $residence,
        int $building,
        int $floor
    ) {
        $this->checkResidenceAccess($request, $residence);

        $building = $residence->buildings()
            ->findOrFail($building);

        $floor = $building->floors()
            ->findOrFail($floor);

        return view('floors.edit', compact(
            'residence',
            'building',
            'floor'
        ));
    }

    /**
     * Modifier un étage.
     */
    public function update(
        Request $request,
        Residence $residence,
        int $building,
        int $floor
    ) {
        $this->checkResidenceAccess($request, $residence);

        $building = $residence->buildings()
            ->findOrFail($building);

        $floor = $building->floors()
            ->findOrFail($floor);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('floors', 'code')
                    ->where('building_id', $building->id)
                    ->ignore($floor->id),
            ],

            'level_number' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],

            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $floor->update([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'level_number' => $validated['level_number'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('residences.buildings.floors.index', [
                $residence,
                $building,
            ])
            ->with('success', 'Étage modifié avec succès.');
    }

    /**
     * Supprimer un étage.
     */
    public function destroy(
        Request $request,
        Residence $residence,
        int $building,
        int $floor
    ) {
        $this->checkResidenceAccess($request, $residence);

        $building = $residence->buildings()
            ->findOrFail($building);

        $floor = $building->floors()
            ->findOrFail($floor);

        if ($floor->rooms()->exists()) {
            throw ValidationException::withMessages([
                'floor' => 'Impossible de supprimer cet étage : des chambres y sont encore rattachées.',
            ]);
        }

        $floor->delete();

        return redirect()
            ->route('residences.buildings.floors.index', [
                $residence,
                $building,
            ])
            ->with('success', 'Étage supprimé avec succès.');
    }
}
