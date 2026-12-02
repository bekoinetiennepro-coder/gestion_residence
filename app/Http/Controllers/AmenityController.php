<?php

namespace App\Http\Controllers;

use App\Models\Amenity;
use App\Models\Residence;
use App\Services\ResidenceAccessService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AmenityController extends Controller
{
    public function __construct(
        protected ResidenceAccessService $residenceAccess
    ) {}

    /**
     * Vérifier les droits d'accès à la résidence.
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
     * Liste des équipements de la résidence.
     */
    public function index(Request $request, Residence $residence)
    {
        $this->checkResidenceAccess($request, $residence);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'string', 'max:80'],
            'status' => [
                'nullable',
                Rule::in(['active', 'inactive']),
            ],
        ]);

        $query = $residence->amenities()
            ->withCount('rooms');

        if (!empty($filters['search'])) {
            $search = $filters['search'];

            $query->where(function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                    ->orWhere('code', 'ILIKE', "%{$search}%");
            });
        }

        if (!empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (!empty($filters['status'])) {
            $query->where(
                'is_active',
                $filters['status'] === 'active'
            );
        }

        $amenities = $query
            ->orderBy('category')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        $categories = $residence->amenities()
            ->whereNotNull('category')
            ->where('category', '<>', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $stats = [
            'total' => $residence->amenities()->count(),
            'active' => $residence->amenities()
                ->where('is_active', true)
                ->count(),
            'inactive' => $residence->amenities()
                ->where('is_active', false)
                ->count(),
        ];

        return view('amenities.index', compact(
            'residence',
            'amenities',
            'categories',
            'filters',
            'stats'
        ));
    }

    /**
     * Formulaire de création.
     */
    public function create(Request $request, Residence $residence)
    {
        $this->checkResidenceAccess($request, $residence);

        return view('amenities.create', compact('residence'));
    }

    /**
     * Enregistrer un équipement.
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
                Rule::unique('amenities', 'code')
                    ->where('residence_id', $residence->id),
            ],

            'category' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:2000'],
            'icon' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $residence->amenities()->create([
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'category' => $validated['category'] ?? null,
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('residences.amenities.index', $residence)
            ->with('success', 'Équipement créé avec succès.');
    }

    /**
     * Formulaire de modification.
     */
    public function edit(
        Request $request,
        Residence $residence,
        int $amenity
    ) {
        $this->checkResidenceAccess($request, $residence);

        $amenity = $residence->amenities()
            ->findOrFail($amenity);

        return view('amenities.edit', compact(
            'residence',
            'amenity'
        ));
    }

    /**
     * Mettre à jour un équipement.
     */
    public function update(
        Request $request,
        Residence $residence,
        int $amenity
    ) {
        $this->checkResidenceAccess($request, $residence);

        $amenity = $residence->amenities()
            ->findOrFail($amenity);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('amenities', 'code')
                    ->where('residence_id', $residence->id)
                    ->ignore($amenity->id),
            ],

            'category' => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:2000'],
            'icon' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $amenity->update([
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'category' => $validated['category'] ?? null,
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('residences.amenities.index', $residence)
            ->with('success', 'Équipement modifié avec succès.');
    }

    /**
     * Supprimer un équipement.
     */
    public function destroy(
        Request $request,
        Residence $residence,
        int $amenity
    ) {
        $this->checkResidenceAccess($request, $residence);

        $amenity = $residence->amenities()
            ->findOrFail($amenity);

        if ($amenity->rooms()->exists()) {
            return redirect()
                ->route('residences.amenities.index', $residence)
                ->with(
                    'error',
                    'Impossible de supprimer cet équipement : il est associé à une ou plusieurs chambres.'
                );
        }

        $amenity->delete();

        return redirect()
            ->route('residences.amenities.index', $residence)
            ->with('success', 'Équipement supprimé avec succès.');
    }
}
