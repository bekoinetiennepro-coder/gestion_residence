<?php

namespace App\Http\Controllers;

use App\Models\Residence;
use App\Services\ResidenceAccessService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BuildingController extends Controller
{
    public function __construct(
        private ResidenceAccessService $accessService
    ) {}

    /**
     * Vérifier l'accès de l'utilisateur à la résidence.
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
     * Liste des bâtiments.
     */
    public function index(Request $request, Residence $residence)
    {
        $this->checkResidenceAccess($request, $residence);

        $buildings = $residence->buildings()
            ->withCount(['floors', 'rooms'])
            ->latest()
            ->paginate(10);

        return view('buildings.index', compact(
            'residence',
            'buildings'
        ));
    }

    /**
     * Formulaire de création.
     */
    public function create(Request $request, Residence $residence)
    {
        $this->checkResidenceAccess($request, $residence);

        return view('buildings.create', compact('residence'));
    }

    /**
     * Enregistrer un bâtiment.
     */
    public function store(Request $request, Residence $residence)
    {
        $this->checkResidenceAccess($request, $residence);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('buildings', 'code')
                    ->where('residence_id', $residence->id),
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'number_of_floors' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        $residence->buildings()->create([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'description' => $validated['description'] ?? null,
            'number_of_floors' => $validated['number_of_floors'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('residences.buildings.index', $residence)
            ->with('success', 'Bâtiment créé avec succès.');
    }

    /**
     * Formulaire de modification.
     */
    public function edit(
        Request $request,
        Residence $residence,
        int $building
    ) {
        $this->checkResidenceAccess($request, $residence);

        $building = $residence->buildings()
            ->findOrFail($building);

        return view('buildings.edit', compact(
            'residence',
            'building'
        ));
    }

    /**
     * Modifier un bâtiment.
     */
    public function update(
        Request $request,
        Residence $residence,
        int $building
    ) {
        $this->checkResidenceAccess($request, $residence);

        $building = $residence->buildings()
            ->findOrFail($building);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('buildings', 'code')
                    ->where('residence_id', $residence->id)
                    ->ignore($building->id),
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'number_of_floors' => [
                'required',
                'integer',
                'min:0',
                'max:100',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ]);

        $building->update([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'description' => $validated['description'] ?? null,
            'number_of_floors' => $validated['number_of_floors'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('residences.buildings.index', $residence)
            ->with('success', 'Bâtiment modifié avec succès.');
    }

    /**
     * Supprimer un bâtiment.
     */
    public function destroy(
        Request $request,
        Residence $residence,
        int $building
    ) {
        $this->checkResidenceAccess($request, $residence);

        $building = $residence->buildings()
            ->findOrFail($building);

        if ($building->rooms()->exists()) {
            throw ValidationException::withMessages([
                'building' => 'Impossible de supprimer ce bâtiment : des chambres y sont encore rattachées.',
            ]);
        }

        if ($building->floors()->exists()) {
            throw ValidationException::withMessages([
                'building' => 'Impossible de supprimer ce bâtiment : des étages y sont encore rattachés.',
            ]);
        }

        $building->delete();

        return redirect()
            ->route('residences.buildings.index', $residence)
            ->with('success', 'Bâtiment supprimé avec succès.');
    }
}
