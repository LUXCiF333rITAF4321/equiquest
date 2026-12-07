<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user || $user->statut !== 'actif') {
            return response()->json(['message' => 'Accès non autorisé ou compte inactif.'], 403);
        }

        if (!in_array($user->role, $roles, true)) {
            return response()->json(['message' => 'Rôle insuffisant pour accéder à cette ressource.'], 403);
        }

        return $next($request);
    }
}
