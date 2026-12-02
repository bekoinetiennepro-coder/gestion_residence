<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Residence;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ResidenceController extends Controller
{
    /**
     * Afficher la liste des résidences.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'status' => [
                'nullable',
                Rule::in(['draft', 'approved', 'rejected']),
            ],
            'search' => ['nullable', 'string', 'max:120'],
        ]);

        $residences = Residence::with('owner')
            ->when(
                $validated['status'] ?? null,
                fn ($query, $status) => $query->where('status', $status)
            )
            ->when(
                $validated['search'] ?? null,
                function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('name', 'ILIKE', "%{$search}%")
                            ->orWhere('city', 'ILIKE', "%{$search}%")
                            ->orWhereHas('owner', function ($ownerQuery) use ($search) {
                                $ownerQuery->where('name', 'ILIKE', "%{$search}%")
                                    ->orWhere('email', 'ILIKE', "%{$search}%");
                            });
                    });
                }
            )
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.residences.index', compact('residences'));
    }

    /**
     * Consulter le dossier d'une résidence.
     */
    public function show(Residence $residence): View
    {
        $residence->load([
            'owner',
            'statusHistories.admin',
        ]);

        return view('admin.residences.show', compact('residence'));
    }

    /**
     * Approuver une résidence.
     */
    public function approve(Residence $residence): RedirectResponse
    {
        $approved = DB::transaction(function () use ($residence) {
            $lockedResidence = Residence::query()
                ->lockForUpdate()
                ->findOrFail($residence->id);

            if ($lockedResidence->status === 'approved') {
                return false;
            }

            $oldStatus = $lockedResidence->status;
            $decisionDate = now();

            $lockedResidence->update([
                'status' => 'approved',
                'validated_at' => $decisionDate,
            ]);

            $lockedResidence->statusHistories()->create([
                'admin_id' => request()->user()->id,
                'old_status' => $oldStatus,
                'new_status' => 'approved',
                'reason' => null,
                'decided_at' => $decisionDate,
            ]);

            return true;
        });

        if (!$approved) {
            return back()->with(
                'status',
                'Cette résidence est déjà approuvée.'
            );
        }

        return redirect()
            ->route('admin.residences.show', $residence)
            ->with('status', 'La résidence a été approuvée avec succès.');
    }

    /**
     * Refuser une résidence avec un motif obligatoire.
     */
    public function reject(Request $request, Residence $residence): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'reason.required' => 'Le motif du refus est obligatoire.',
            'reason.min' => 'Le motif doit contenir au moins 10 caractères.',
            'reason.max' => 'Le motif ne peut pas dépasser 3000 caractères.',
        ]);

        DB::transaction(function () use ($residence, $validated, $request) {
            $lockedResidence = Residence::query()
                ->lockForUpdate()
                ->findOrFail($residence->id);

            $oldStatus = $lockedResidence->status;
            $decisionDate = now();

            $lockedResidence->update([
                'status' => 'rejected',
                'validated_at' => null,
            ]);

            $lockedResidence->statusHistories()->create([
                'admin_id' => $request->user()->id,
                'old_status' => $oldStatus,
                'new_status' => 'rejected',
                'reason' => $validated['reason'],
                'decided_at' => $decisionDate,
            ]);
        });

        return redirect()
            ->route('admin.residences.show', $residence)
            ->with('status', 'La résidence a été refusée. Le motif a été enregistré.');
    }
}
