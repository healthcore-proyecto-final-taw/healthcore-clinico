<?php

namespace App\Http\Controllers;

use App\Exceptions\CoreApiException;
use App\Services\CoreApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpedienteController extends Controller
{
    public function create(string $pacienteId): View
    {
        $paciente = session("pacientes_cache.{$pacienteId}") ?? ['id' => $pacienteId];

        return view('expedientes.create', [
            'paciente' => $paciente,
        ]);
    }

    public function store(Request $request, string $pacienteId, CoreApi $coreApi): RedirectResponse
    {
        $validated = $request->validate([
            'motivo' => ['required', 'string', 'max:500'],
            'diagnostico' => ['required', 'string', 'max:500'],
            'notas' => ['nullable', 'string', 'max:2000'],
        ], [
            'motivo.required' => 'El motivo de la consulta es obligatorio.',
            'diagnostico.required' => 'El diagnóstico es obligatorio.',
        ]);

        $payload = [
            'paciente_id' => is_numeric($pacienteId) ? (int) $pacienteId : $pacienteId,
            'motivo' => trim($validated['motivo']),
            'diagnostico' => trim($validated['diagnostico']),
            'notas' => trim((string) ($validated['notas'] ?? '')),
        ];

        try {
            $coreApi->post('/expedientes', $payload);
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

        return redirect()
            ->route('pacientes.show', $pacienteId)
            ->with('success', 'Consulta registrada en el expediente del paciente.');
    }
}
