<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsProfesseur
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()->role !== 'professeur') {
            abort(403, 'Accès réservé aux professeurs.');
        }

        return $next($request);
    }
}
