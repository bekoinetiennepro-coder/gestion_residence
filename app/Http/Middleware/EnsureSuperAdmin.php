<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || $user->status !== 'active') {
            abort(403, "Accès réservé à l'administration.");
        }

        $isSuperAdmin = DB::table('model_has_roles')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('model_has_roles.model_id', $user->getKey())
            ->where('model_has_roles.model_type', $user->getMorphClass())
            ->where('model_has_roles.residence_id', 0)
            ->where('roles.name', 'super_admin')
            ->where('roles.guard_name', 'web')
            ->exists();

        if (!$isSuperAdmin) {
            abort(403, "Vous n'avez pas les droits d'administration.");
        }

        return $next($request);
    }
}
