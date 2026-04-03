<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProfesseurMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if (! $user) {
            abort(403, 'Accès refusé. Vous devez être professeur.');
        }

        // Les admins ont accès
        if (!empty($user->admin)) {
            return $next($request);
        }

        if ($user->permission=='professeur') {
            return $next($request);
        }

        abort(403, 'Accès refusé. Vous devez être professeur.');
    }
}