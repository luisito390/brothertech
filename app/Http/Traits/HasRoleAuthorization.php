<?php

namespace App\Http\Traits;

use Illuminate\Support\Facades\Auth;

trait HasRoleAuthorization
{
    /**
     * Verificar si el usuario es propietario
     */
    protected function requirePropietario(): void
    {
        $user = Auth::user();

        if (!$user) {
            abort(401, 'No autenticado.');
        }

        if (!(bool) $user->is_propietario) {
            abort(403, 'No tienes permiso para acceder a esta sección.');
        }
    }
}