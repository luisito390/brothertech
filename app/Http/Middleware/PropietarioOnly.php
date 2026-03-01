<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PropietarioOnly
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        // OJO: tu tabla/roles ya usa is_propietario
        if (!$user || !$user->is_propietario) {
            abort(403, 'No autorizado.');
        }

        return $next($request);
    }
}
