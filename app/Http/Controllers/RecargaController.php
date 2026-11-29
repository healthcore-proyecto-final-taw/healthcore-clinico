<?php

namespace App\Http\Controllers;

use App\Exceptions\CoreApiException;
use App\Services\CoreApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RecargaController extends Controller
{
    public function create(string $pacienteId): View
    {
        $paciente = session("pacientes_cache.{$pacienteId}") ?? ['id' => $pacienteId];

        return view('recargas.create', [
            'paciente' => $paciente,
            'idempotencyKey' => (string) Str::uuid(),
        ]);
    }

    public function store(Request $request, string $pacienteId, CoreApi $coreApi): RedirectResponse
    {
        $validated = $request->validate([
            'monto' => ['required', 'numeric', 'min:1', 'max:100000'],
            'idempotency_key' => ['required', 'string', 'max:100'],
        ], [
            'monto.required' => 'Ingresa el monto a recargar.',
            'monto.numeric' => 'El monto debe ser numérico.',
            'monto.min' => 'El monto mínimo de recarga es $1.00.',
        ]);

        try {
            $response = $coreApi->post(
                "/pacientes/{$pacienteId}/recargas",
                ['monto' => (float) $validated['monto']],
                ['Idempotency-Key' => $validated['idempotency_key']]
            );
        } catch (CoreApiException $e) {
            if ($e->isUnauthorized()) {
                return redirect()->route('login')->with('error', $e->getMessage());
            }

            $redirect = back()->withInput()->with('error', $e->getMessage());
            if ($e->errors() !== []) {
                $redirect->withErrors($e->errors());
            }

            return $redirect;
        }

        $nuevaCobertura = $response['cobertura_actual'] ?? $response['cobertura'] ?? null;
        if ($nuevaCobertura !== null) {
            $paciente = session("pacientes_cache.{$pacienteId}", ['id' => $pacienteId]);
            $paciente['cobertura'] = (float) $nuevaCobertura;
            session(["pacientes_cache.{$pacienteId}" => $paciente]);
        }

        return redirect()
            ->route('pacientes.show', $pacienteId)
            ->with('success', 'Recarga de cobertura aplicada correctamente.');
    }
}
