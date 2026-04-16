<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    /**
     * Verifica que exista una sesión de admin activa.
     * Si no hay sesión, devuelve 401 en vez de redirigir.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('admin_id')) {
            return response()->json([
                'message' => 'No autenticado. Inicia sesión en /api/auth/login.'
            ], 401);
        }

        return $next($request);
    }
}
