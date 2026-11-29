<?php

namespace App\Http\Controllers;

use App\Exceptions\CoreApiException;
use App\Services\CoreApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RecetaController extends Controller
{
    public function create(Request $request, string $pacienteId, CoreApi $coreApi): View|RedirectResponse
    {
        try {
            $medResponse = $coreApi->get('/medicamentos');
        } catch (CoreApiException $e) {
            if ($e->isUnauthorized()) {
                return redirect()->route('login')->with('error', $e->getMessage());
            }

            return redirect()
                ->route('pacientes.show', $pacienteId)
                ->with('error', $e->getMessage());
        }

        $medicamentos = $medResponse['data']
            ?? $medResponse['medicamentos']
            ?? (array_is_list($medResponse) ? $medResponse : []);

        $expedientes = [];
        try {
            $expResponse = $coreApi->get("/pacientes/{$pacienteId}/expedientes");
            $expedientes = $expResponse['data']
                ?? $expResponse['expedientes']
                ?? (array_is_list($expResponse) ? $expResponse : []);
        } catch (CoreApiException) {
            // Si falla la carga de expedientes, el médico aún puede emitir la receta.
        }

        $paciente = session("pacientes_cache.{$pacienteId}") ?? ['id' => $pacienteId];

        return view('recetas.create', [
            'paciente' => $paciente,
            'medicamentos' => $medicamentos,
            'expedientes' => $expedientes,
            'expedienteIdSeleccionado' => $request->query('expediente_id'),
        ]);
    }

    public function store(Request $request, string $pacienteId, CoreApi $coreApi): RedirectResponse
    {
        $validated = $request->validate([
            'expediente_id' => ['nullable', 'integer'],
            'cantidades' => ['required', 'array'],
            'cantidades.*' => ['nullable', 'integer', 'min:0', 'max:100'],
        ], [
            'cantidades.required' => 'Selecciona al menos un medicamento.',
        ]);

        $items = [];
        foreach ($validated['cantidades'] as $medicamentoId => $cantidad) {
            $qty = (int) ($cantidad ?? 0);
            if ($qty > 0) {
                $items[] = [
                    'medicamento_id' => is_numeric($medicamentoId) ? (int) $medicamentoId : $medicamentoId,
                    'cantidad' => $qty,
                ];
            }
        }

        if ($items === []) {
            return back()
                ->withInput()
                ->with('error', 'Debes indicar una cantidad mayor a 0 en al menos un medicamento.');
        }

        $payload = [
            'paciente_id' => is_numeric($pacienteId) ? (int) $pacienteId : $pacienteId,
            'items' => $items,
        ];

        if (! empty($validated['expediente_id'])) {
            $payload['expediente_id'] = (int) $validated['expediente_id'];
        }

        try {
            $response = $coreApi->post('/recetas', $payload);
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

        $receta = $response['data'] ?? $response['receta'] ?? $response;
        session()->flash('receta_emitida', $receta);

        return redirect()
            ->route('recetas.emitida', $pacienteId)
            ->with('success', 'Receta digital firmada y emitida correctamente.');
    }

    public function emitida(string $pacienteId): View|RedirectResponse
    {
        $receta = session('receta_emitida');

        if (! is_array($receta)) {
            return redirect()->route('pacientes.show', $pacienteId);
        }

        $paciente = session("pacientes_cache.{$pacienteId}") ?? ['id' => $pacienteId];

        return view('recetas.emitida', [
            'paciente' => $paciente,
            'receta' => $receta,
        ]);
    }
}
