<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Gérer la vérification des rôles pour l'accès aux routes
     *
     * @param Request $request
     * @param Closure $next
     * @param mixed ...$roles
     * @return Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Vérifier si l'utilisateur est authentifié
        if (!$request->user()) {
            Log::warning('Tentative d\'accès non authentifié', [
                'route' => $request->route()->getName(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);
            return redirect()->route('login')->with('error', 'Vous devez être connecté pour accéder à cette page.');
        }

        $user = $request->user();

        // Vérifier si l'utilisateur a des rôles assignés
        if ($user->roles()->count() === 0) {
            Log::info('Utilisateur sans rôle tenté d\'accéder à une route protégée', [
                'user_id' => $user->id,
                'email' => $user->email,
                'route' => $request->route()->getName()
            ]);
            return redirect()->route('waiting.approval')->with('info', 'Votre compte est en attente d\'approbation.');
        }

        // Traiter les rôles multiples (séparés par des virgules)
        $requiredRoles = [];
        foreach ($roles as $role) {
            if (strpos($role, ',') !== false) {
                $requiredRoles = array_merge($requiredRoles, explode(',', $role));
            } else {
                $requiredRoles[] = $role;
            }
        }

        // Vérifier si l'utilisateur a au moins un des rôles requis
        foreach ($requiredRoles as $role) {
            if ($user->hasRole(trim($role))) {
                Log::info('Accès autorisé', [
                    'user_id' => $user->id,
                    'role' => trim($role),
                    'route' => $request->route()->getName()
                ]);
                return $next($request);
            }
        }

        // Enregistrer la tentative d'accès non autorisée
        Log::warning('Tentative d\'accès non autorisé', [
            'user_id' => $user->id,
            'email' => $user->email,
            'required_roles' => $requiredRoles,
            'user_roles' => $user->roles->pluck('slug')->toArray(),
            'route' => $request->route()->getName(),
            'ip' => $request->ip()
        ]);

        abort(403, 'Accès refusé. Rôles requis: ' . implode(', ', $requiredRoles) . '. Contactez l\'administrateur si vous pensez qu\'il s\'agit d\'une erreur.');
    }
}