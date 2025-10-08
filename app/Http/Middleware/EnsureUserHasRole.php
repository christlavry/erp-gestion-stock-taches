<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    public function handle(Request $request, Closure $next): Response
    {
        // Si l'utilisateur n'a aucun rôle
        if ($request->user() && $request->user()->roles()->count() === 0) {
            // Rediriger vers la page d'attente
            return redirect()->route('waiting.approval');
        }

        return $next($request);
    }
}