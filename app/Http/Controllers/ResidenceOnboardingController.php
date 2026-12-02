<?php

namespace App\Http\Controllers;

use App\Models\Residence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class ResidenceOnboardingController extends Controller
{
    /**
     * Afficher le formulaire de création d'une résidence.
     */
    public function create(): View
    {
        return view('onboarding.residence.create');
    }

    /**
     * Enregistrer la résidence et attribuer son propriétaire.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],

            'type' => [
                'required',
                'string',
                Rule::in([
                    'hotel',
                    'residence',
                    'appartement_meuble',
                    'studio',
                    'autre',
                ]),
            ],

            'city' => ['required', 'string', 'max:120'],
            'district' => ['nullable', 'string', 'max:120'],
            'address' => ['nullable', 'string', 'max:1000'],

            'email' => ['nullable', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:30'],

            'description' => ['nullable', 'string', 'max:5000'],
        ]);

        $user = $request->user();

        $registrar = app(PermissionRegistrar::class);
        $previousTeamId = $registrar->getPermissionsTeamId();

        try {
            DB::transaction(function () use (
                $validated,
                $user,
                $registrar
            ) {
                $code = 'RES-' . Str::upper(Str::random(10));

                $residence = Residence::create([
                    'owner_id' => $user->id,
                    'name' => $validated['name'],
                    'code' => $code,
                    'type' => $validated['type'],
                    'description' => $validated['description'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'phone' => $validated['phone'] ?? null,
                    'country' => "Côte d'Ivoire",
                    'city' => $validated['city'],
                    'district' => $validated['district'] ?? null,
                    'address' => $validated['address'] ?? null,
                    'currency' => 'XOF',
                    'status' => 'draft',
                ]);

                // Ajouter le propriétaire à la résidence.
                $residence->users()->attach($user->id, [
                    'status' => 'active',
                    'joined_at' => now(),
                ]);

                // Définir le contexte de permissions de la résidence.
                $registrar->setPermissionsTeamId($residence->id);

                // Créer le rôle propriétaire dans cette résidence.
                $role = Role::query()
                    ->where('name', 'proprietaire')
                    ->where('guard_name', 'web')
                    ->where('residence_id', $residence->id)
                    ->first();

                if (!$role) {
                    $role = Role::create([
                        'name' => 'proprietaire',
                        'guard_name' => 'web',
                        'residence_id' => $residence->id,
                    ]);
                }

                // Attribuer le rôle au propriétaire.
                $user->unsetRelation('roles');
                $user->assignRole($role);
            });
        } finally {
            // Restaurer le contexte précédent.
            $registrar->setPermissionsTeamId($previousTeamId);
        }

        return redirect()
            ->route('dashboard')
            ->with(
                'status',
                'Votre établissement a été enregistré. Il est en attente de validation par l’administration.'
            );
    }
}
