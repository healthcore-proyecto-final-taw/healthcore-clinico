<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MedicoAutenticado
{
    /**
     * Verifica que exista una sesión activa de médico antes de permitir el acceso al panel clínico.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = session('medico_token');

        if (! is_string($token) || $token === '') {
            return redirect()
                ->route('login')
                ->with('error', 'Inicia sesión con tu cuenta de médico para continuar.');
        }

        return $next($request);
    }
}
