<?php

namespace App\Http\Controllers;

use App\Models\Residence;
use App\Models\RoomType;
use App\Services\ResidenceAccessService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomTypeController extends Controller
{
    public function __construct(
        protected ResidenceAccessService $residenceAccess
    ) {}

    /**
     * Vérifier que l'utilisateur peut accéder à la résidence.
     */
    private function checkResidenceAccess(
        Request $request,
        Residence $residence
    ): void {
        $this->residenceAccess->authorizeAccess(
            $request->user(),
            $residence
        );
    }

    /**
     * Liste des types de chambres.
     */
    public function index(Request $request, Residence $residence)
    {
        $this->checkResidenceAccess($request, $residence);

        $roomTypes = $residence->roomTypes()
            ->withCount('rooms')
            ->orderBy('name')
            ->paginate(10);

        return view('room-types.index', compact(
            'residence',
            'roomTypes'
        ));
    }

    /**
     * Formulaire de création.
     */
    public function create(Request $request, Residence $residence)
    {
        $this->checkResidenceAccess($request, $residence);

        return view('room-types.create', compact('residence'));
    }

    /**
     * Enregistrer un type de chambre.
     */
    public function store(Request $request, Residence $residence)
    {
        $this->checkResidenceAccess($request, $residence);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('room_types', 'code')
                    ->where('residence_id', $residence->id),
            ],
            'description' => ['nullable', 'string'],
            'default_capacity' => ['required', 'integer', 'min:1'],
            'default_adults' => ['required', 'integer', 'min:1'],
            'default_children' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        RoomType::create([
            'residence_id' => $residence->id,
            'name' => $validated['name'],
            'code' => $validated['code'],
            'description' => $validated['description'] ?? null,
            'default_capacity' => $validated['default_capacity'],
            'default_adults' => $validated['default_adults'],
            'default_children' => $validated['default_children'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('residences.room-types.index', $residence)
            ->with('success', 'Type de chambre créé avec succès.');
    }

    /**
     * Formulaire de modification.
     */
    public function edit(
        Request $request,
        Residence $residence,
        int $roomType
    ) {
        $this->checkResidenceAccess($request, $residence);

        $roomType = $residence->roomTypes()
            ->findOrFail($roomType);

        return view('room-types.edit', compact(
            'residence',
            'roomType'
        ));
    }

    /**
     * Mettre à jour un type de chambre.
     */
    public function update(
        Request $request,
        Residence $residence,
        int $roomType
    ) {
        $this->checkResidenceAccess($request, $residence);

        $roomType = $residence->roomTypes()
            ->findOrFail($roomType);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('room_types', 'code')
                    ->where('residence_id', $residence->id)
                    ->ignore($roomType->id),
            ],
            'description' => ['nullable', 'string'],
            'default_capacity' => ['required', 'integer', 'min:1'],
            'default_adults' => ['required', 'integer', 'min:1'],
            'default_children' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $roomType->update([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'description' => $validated['description'] ?? null,
            'default_capacity' => $validated['default_capacity'],
            'default_adults' => $validated['default_adults'],
            'default_children' => $validated['default_children'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('residences.room-types.index', $residence)
            ->with('success', 'Type de chambre modifié avec succès.');
    }

    /**
     * Supprimer un type de chambre.
     */
    public function destroy(
        Request $request,
        Residence $residence,
        int $roomType
    ) {
        $this->checkResidenceAccess($request, $residence);

        $roomType = $residence->roomTypes()
            ->findOrFail($roomType);

        if ($roomType->rooms()->exists()) {
            return redirect()
                ->route('residences.room-types.index', $residence)
                ->with(
                    'error',
                    'Impossible de supprimer ce type : des chambres y sont associées.'
                );
        }

        $roomType->delete();

        return redirect()
            ->route('residences.room-types.index', $residence)
            ->with('success', 'Type de chambre supprimé avec succès.');
    }
}
