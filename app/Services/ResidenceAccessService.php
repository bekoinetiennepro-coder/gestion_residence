<?php

namespace App\Services;

use App\Models\Residence;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class ResidenceAccessService
{
    /**
     * Vérifie si l'utilisateur est administrateur global.
     */
    private function isSuperAdmin(User $user): bool
    {
        return DB::table('model_has_roles')
            ->join(
                'roles',
                'roles.id',
                '=',
                'model_has_roles.role_id'
            )
            ->where('model_has_roles.model_id', $user->getKey())
            ->where('model_has_roles.model_type', $user->getMorphClass())
            ->where('model_has_roles.residence_id', 0)
            ->where('roles.name', 'super_admin')
            ->where('roles.guard_name', 'web')
            ->exists();
    }

    /**
     * Vérifie si un utilisateur peut accéder à une résidence.
     */
    public function canAccess(User $user, Residence $residence): bool
    {
        if ($user->status !== 'active') {
            return false;
        }

        // L'administrateur global accède à toutes les résidences.
        if ($this->isSuperAdmin($user)) {
            return true;
        }

        // Le propriétaire a automatiquement accès.
        if ($user->ownedResidences()
            ->whereKey($residence->id)
            ->exists()) {
            return true;
        }

        // Un collaborateur doit avoir une affectation active.
        return $user->residences()
            ->where('residences.id', $residence->id)
            ->wherePivot('status', 'active')
            ->exists();
    }

    /**
     * Refuse l'accès si l'utilisateur n'est pas autorisé.
     */
    public function authorizeAccess(User $user, Residence $residence): void
    {
        if (!$this->canAccess($user, $residence)) {
            throw new AuthorizationException(
                "Vous n'avez pas accès à cet établissement."
            );
        }
    }
}
