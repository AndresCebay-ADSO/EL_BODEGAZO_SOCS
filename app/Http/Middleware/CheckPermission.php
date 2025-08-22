<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckPermission
{
    public function handle($request, $next, $permission)
    {
        if (!auth()->user()->rol->hasPermission($permission)) {
            abort(403, 'No tienes permiso para realizar esta acción');
        }
        return $next($request);
    }
}