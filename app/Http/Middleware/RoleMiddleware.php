<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        // Vérifier si l'utilisateur est connecté
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $allowedRoles = explode('|', $roles); // Utilisation de "|" pour séparer les rôles

        // Vérifier si l'utilisateur a l'un des rôles autorisés
        if (in_array($user->role, $allowedRoles)) {
            return $next($request);
        }

        // Sinon on renvoie une erreur 403
        abort(403, 'Accès refusé. Votre rôle (' . $user->role . ') n\'est pas autorisé.');
    }
}
