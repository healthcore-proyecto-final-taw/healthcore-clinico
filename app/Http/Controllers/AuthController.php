<?php

namespace App\Http\Controllers;

use App\Exceptions\CoreApiException;
use App\Services\CoreApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (session('medico_token')) {
            return redirect()->route('panel');
        }

        return view('auth.login');
    }

    public function login(Request $request, CoreApi $coreApi): RedirectResponse
    {
        $credentials = $request->validate([
            'correo' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'correo.required' => 'Ingresa tu correo electrónico.',
            'correo.email' => 'El correo electrónico no tiene un formato válido.',
            'password.required' => 'Ingresa tu contraseña.',
        ]);

        try {
            $response = $coreApi->post('/auth/medicos/login', [
                'email' => $credentials['correo'],
                'password' => $credentials['password'],
            ]);
        } catch (CoreApiException $e) {
            $redirect = back()
                ->withInput($request->only('correo'))
                ->with('error', $e->getMessage());

            if ($e->errors() !== []) {
                $redirect->withErrors($e->errors());
            }

            return $redirect;
        }

        $token = $response['token'] ?? $response['access_token'] ?? null;

        if (! is_string($token) || $token === '') {
            return back()
                ->withInput($request->only('correo'))
                ->with('error', 'El núcleo no devolvió un token de autenticación válido.');
        }

        $request->session()->regenerate();
        session([
            'medico_token' => $token,
            'medico_data' => $response['medico'] ?? $response['user'] ?? [
                'correo' => $credentials['correo'],
            ],
        ]);

        try {
            $nodo = $coreApi->get('/nodos/me');
            session(['nodo_data' => $nodo]);
        } catch (CoreApiException) {
            // Si /nodos/me falla temporalmente, no bloqueamos el inicio de sesión del médico.
        }

        return redirect()
            ->intended(route('panel'))
            ->with('success', 'Sesión iniciada correctamente.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['medico_token', 'medico_data', 'nodo_data']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Has cerrado sesión correctamente.');
    }
}
