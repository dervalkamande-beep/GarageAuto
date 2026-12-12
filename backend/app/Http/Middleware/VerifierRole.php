<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifierRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$role): Response
    {
    // verfication si l utilisateru existe et ou son statut est inactif
        $utilisateur = $request->user();
            if(!$utilisateur || $utilisateur->statut !== 'actif')
                {
                    return response()->json([
                        'message' => 'Acces refusé'
                    ], 403);
                }
                else {
    // verification du role de l utilisateur
                    if(!in_array($utilisateur->role, $role))
                        {
                            return response()->json([
                                'message' => 'Acces interdit',
                            ], 403);
                        }
                }

        return $next($request);
    }
}
