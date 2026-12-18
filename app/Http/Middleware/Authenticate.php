<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        // El catálogo no ofrece acceso de usuarios; conserva un destino válido
        // por si alguna ruta protegida se agrega accidentalmente.
        if (! $request->expectsJson()) {
            return route('inicio');
        }
    }
}
