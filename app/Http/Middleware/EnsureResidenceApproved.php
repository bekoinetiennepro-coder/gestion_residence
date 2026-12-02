<?php

namespace App\Http\Middleware;

use App\Models\Residence;
use App\Services\ResidenceAccessService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureResidenceApproved
{
    public function __construct(
        private ResidenceAccessService $residenceAccess
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(401);
        }

        $residenceParameter = $request->route('residence');

        if ($residenceParameter instanceof Residence) {
            $residence = $residenceParameter;
        } else {
            $residence = Residence::findOrFail($residenceParameter);
        }

        // Vérifier que l'utilisateur appartient à cette résidence.
        $this->residenceAccess->authorizeAccess($user, $residence);

        // Seules les résidences approuvées peuvent utiliser les modules.
        if ($residence->status !== 'approved') {
            $message = match ($residence->status) {
                'draft' => 'Votre établissement est en attente de validation par l’administration.',
                'rejected' => 'Votre établissement a été refusé. Veuillez consulter votre dossier et le corriger.',
                default => 'Votre établissement ne peut pas encore accéder aux modules de gestion.',
            };

            return redirect()
                ->route('dashboard')
                ->with('status', $message);
        }

        return $next($request);
    }
}
