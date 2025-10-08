<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class SecurityMiddleware
{
    /**
     * Middleware de sécurité pour gérer les sessions et la sécurité des utilisateurs
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // Vérifier si le compte est actif
            if (method_exists($user, 'is_active') && !$user->is_active) {
                Auth::logout();
                Log::warning('Tentative de connexion avec un compte désactivé', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'ip' => $request->ip()
                ]);
                return redirect()->route('login')->with('error', 'Votre compte a été désactivé. Contactez l\'administrateur.');
            }

            // Vérifier la dernière activité (session timeout personnalisé)
            $lastActivity = session('last_activity', time());
            $sessionTimeout = config('session.lifetime') * 60; // Convertir en secondes
            
            if (time() - $lastActivity > $sessionTimeout) {
                Auth::logout();
                session()->flush();
                Log::info('Session expirée pour l\'utilisateur', [
                    'user_id' => $user->id,
                    'last_activity' => date('Y-m-d H:i:s', $lastActivity)
                ]);
                return redirect()->route('login')->with('info', 'Votre session a expiré. Veuillez vous reconnecter.');
            }

            // Mettre à jour la dernière activité
            session(['last_activity' => time()]);

            // Vérifier les tentatives de connexion multiples (protection contre le détournement de session)
            $currentIp = $request->ip();
            $sessionIp = session('user_ip');
            
            if ($sessionIp && $sessionIp !== $currentIp) {
                Log::warning('Changement d\'IP détecté pour la session', [
                    'user_id' => $user->id,
                    'original_ip' => $sessionIp,
                    'current_ip' => $currentIp
                ]);
                
                // Optionnel: déconnecter l'utilisateur en cas de changement d'IP suspect
                // Auth::logout();
                // return redirect()->route('login')->with('error', 'Activité suspecte détectée. Veuillez vous reconnecter.');
            }

            // Enregistrer l'IP de la session si pas encore fait
            if (!$sessionIp) {
                session(['user_ip' => $currentIp]);
            }
        }

        return $next($request);
    }
}
