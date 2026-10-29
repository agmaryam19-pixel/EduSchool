<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUserIsEleve
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()->role !== 'eleve') {
            abort(403, 'Accès réservé aux élèves.');
        }

        return $next($request);
    }
}
