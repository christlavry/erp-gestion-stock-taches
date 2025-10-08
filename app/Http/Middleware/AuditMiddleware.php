<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class AuditMiddleware
{
    /**
     * Middleware d'audit pour enregistrer les actions des utilisateurs
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Enregistrer les actions importantes
        if (Auth::check()) {
            $user = Auth::user();
            $route = $request->route();
            $routeName = $route ? $route->getName() : 'unknown';
            $method = $request->method();

            // Actions à auditer
            $auditableActions = [
                'POST', 'PUT', 'PATCH', 'DELETE'
            ];

            $sensitiveRoutes = [
                'admin.', 'rh.', 'comptable.', 'stock.',
                'profile.update', 'profile.destroy',
                'users.', 'roles.'
            ];

            // Vérifier si l'action doit être auditée
            $shouldAudit = in_array($method, $auditableActions) || 
                          $this->isSensitiveRoute($routeName, $sensitiveRoutes);

            if ($shouldAudit) {
                $auditData = [
                    'user_id' => $user->id,
                    'user_email' => $user->email,
                    'action' => $method,
                    'route' => $routeName,
                    'url' => $request->fullUrl(),
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'status_code' => $response->getStatusCode(),
                    'timestamp' => now()->toISOString()
                ];

                // Ajouter les données de la requête pour certaines actions
                if (in_array($method, ['POST', 'PUT', 'PATCH'])) {
                    $auditData['request_data'] = $this->sanitizeRequestData($request->all());
                }

                Log::channel('audit')->info('Action utilisateur', $auditData);
            }
        }

        return $response;
    }

    /**
     * Vérifier si la route est sensible
     */
    private function isSensitiveRoute(string $routeName, array $sensitiveRoutes): bool
    {
        foreach ($sensitiveRoutes as $pattern) {
            if (str_starts_with($routeName, $pattern)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Nettoyer les données de la requête (supprimer les mots de passe, etc.)
     */
    private function sanitizeRequestData(array $data): array
    {
        $sensitiveFields = ['password', 'password_confirmation', 'current_password', 'token'];
        
        foreach ($sensitiveFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = '[REDACTED]';
            }
        }

        return $data;
    }
}
