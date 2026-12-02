<?php

namespace App\Http\Controllers;

use App\Models\Residence;
use App\Models\RatePlan;
use App\Services\ResidenceAccessService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RatePlanController extends Controller
{
    public function __construct(
        protected ResidenceAccessService $residenceAccess
    ) {}

    private function checkResidenceAccess(
        Request $request,
        Residence $residence
    ): void {
        $this->residenceAccess->authorizeAccess(
            $request->user(),
            $residence
        );
    }

    public function index(Request $request, Residence $residence)
    {
        $this->checkResidenceAccess($request, $residence);

        $ratePlans = $residence->ratePlans()
            ->withCount('rates')
            ->orderBy('name')
            ->paginate(10);

        return view('rate-plans.index', compact(
            'residence',
            'ratePlans'
        ));
    }

    public function create(Request $request, Residence $residence)
    {
        $this->checkResidenceAccess($request, $residence);

        return view('rate-plans.create', compact('residence'));
    }

    public function store(Request $request, Residence $residence)
    {
        $this->checkResidenceAccess($request, $residence);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rate_plans', 'code')
                    ->where('residence_id', $residence->id),
            ],
            'description' => ['nullable', 'string'],
            'is_refundable' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $residence->ratePlans()->create([
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'description' => $validated['description'] ?? null,
            'is_refundable' => $request->boolean('is_refundable'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('residences.rate-plans.index', $residence)
            ->with('success', 'Plan tarifaire créé avec succès.');
    }

    public function edit(
        Request $request,
        Residence $residence,
        int $ratePlan
    ) {
        $this->checkResidenceAccess($request, $residence);

        $ratePlan = $residence->ratePlans()
            ->findOrFail($ratePlan);

        return view('rate-plans.edit', compact(
            'residence',
            'ratePlan'
        ));
    }

    public function update(
        Request $request,
        Residence $residence,
        int $ratePlan
    ) {
        $this->checkResidenceAccess($request, $residence);

        $ratePlan = $residence->ratePlans()
            ->findOrFail($ratePlan);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rate_plans', 'code')
                    ->where('residence_id', $residence->id)
                    ->ignore($ratePlan->id),
            ],
            'description' => ['nullable', 'string'],
            'is_refundable' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $ratePlan->update([
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'description' => $validated['description'] ?? null,
            'is_refundable' => $request->boolean('is_refundable'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('residences.rate-plans.index', $residence)
            ->with('success', 'Plan tarifaire modifié avec succès.');
    }

    public function destroy(
        Request $request,
        Residence $residence,
        int $ratePlan
    ) {
        $this->checkResidenceAccess($request, $residence);

        $ratePlan = $residence->ratePlans()
            ->findOrFail($ratePlan);

        if ($ratePlan->rates()->exists()) {
            return redirect()
                ->route('residences.rate-plans.index', $residence)
                ->with(
                    'error',
                    'Impossible de supprimer ce plan : des tarifs y sont associés.'
                );
        }

        $ratePlan->delete();

        return redirect()
            ->route('residences.rate-plans.index', $residence)
            ->with('success', 'Plan tarifaire supprimé avec succès.');
    }
}
