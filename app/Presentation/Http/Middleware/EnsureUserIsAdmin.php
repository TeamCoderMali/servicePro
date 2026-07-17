<?php

namespace App\Presentation\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Gère la requête entrante. Restreint l'accès aux administrateurs.
     *
     * @param  Request  $request
     * @param  Closure  $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth('web')->user();

        if (!$user || !$user->type->estAdmin()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Accès non autorisé.'], 403);
            }
            return redirect()->route('admin.login')->with('error', 'Vous devez être administrateur pour accéder à cette page.');
        }

        return $next($request);
    }
}
