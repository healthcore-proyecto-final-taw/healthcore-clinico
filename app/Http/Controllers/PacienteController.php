<?php

namespace App\Http\Controllers;

use App\Exceptions\CoreApiException;
use App\Services\CoreApi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PacienteController extends Controller
{
    public function index(Request $request, CoreApi $coreApi): View|RedirectResponse
    {
        $curp = strtoupper(trim((string) $request->query('curp', '')));
        $paciente = null;
        $notFound = false;

        if ($curp !== '') {
            try {
                $response = $coreApi->get('/pacientes', ['curp' => $curp]);
                $paciente = $response['data'] ?? $response['paciente'] ?? $response;

                if (isset($paciente['id'])) {
                    session(["pacientes_cache.{$paciente['id']}" => $paciente]);
                }
            } catch (CoreApiException $e) {
                if ($e->isUnauthorized()) {
                    return redirect()->route('login')->with('error', $e->getMessage());
                }

                if ($e->statusCode() === 404) {
                    $notFound = true;
                } else {
                    return back()->with('error', $e->getMessage());
                }
            }
        }

        return view('pacientes.index', [
            'curp' => $curp,
            'paciente' => $paciente,
            'notFound' => $notFound,
        ]);
    }

    public function create(Request $request): View
    {
        return view('pacientes.create', [
            'curpInicial' => strtoupper(trim((string) $request->query('curp', ''))),
        ]);
    }

    public function store(Request $request, CoreApi $coreApi): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'curp' => ['required', 'string', 'min:10', 'max:18'],
            'fecha_nacimiento' => ['nullable', 'date'],
            'cobertura' => ['nullable', 'numeric', 'min:0'],
        ], [
            'nombre.required' => 'El nombre completo del paciente es obligatorio.',
            'curp.required' => 'El CURP es obligatorio.',
            'curp.min' => 'El CURP debe tener al menos 10 caracteres.',
            'curp.max' => 'El CURP no puede exceder 18 caracteres.',
            'fecha_nacimiento.date' => 'La fecha de nacimiento no es válida.',
            'cobertura.numeric' => 'La cobertura debe ser un monto numérico.',
            'cobertura.min' => 'La cobertura no puede ser negativa.',
        ]);

        $payload = [
            'nombre' => trim($validated['nombre']),
            'curp' => strtoupper(trim($validated['curp'])),
        ];

        if (! empty($validated['fecha_nacimiento'])) {
            $payload['fecha_nacimiento'] = $validated['fecha_nacimiento'];
        }

        if (isset($validated['cobertura']) && $validated['cobertura'] !== '') {
            $payload['cobertura'] = (float) $validated['cobertura'];
        }

        try {
            $response = $coreApi->post('/pacientes', $payload);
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

        $paciente = $response['data'] ?? $response['paciente'] ?? $response;
        $id = $paciente['id'] ?? null;

        if ($id === null) {
            return redirect()
                ->route('pacientes.index', ['curp' => $payload['curp']])
                ->with('success', 'Paciente registrado correctamente.');
        }

        session(["pacientes_cache.{$id}" => $paciente]);

        return redirect()
            ->route('pacientes.show', $id)
            ->with('success', 'Paciente registrado correctamente.');
    }

    public function show(string $id, CoreApi $coreApi): View|RedirectResponse
    {
        try {
            $response = $coreApi->get("/pacientes/{$id}/expedientes");
        } catch (CoreApiException $e) {
            if ($e->isUnauthorized()) {
                return redirect()->route('login')->with('error', $e->getMessage());
            }

            return redirect()
                ->route('pacientes.index')
                ->with('error', $e->getMessage());
        }

        $expedientes = $response['data']
            ?? $response['expedientes']
            ?? (array_is_list($response) ? $response : []);

        $paciente = $response['paciente']
            ?? session("pacientes_cache.{$id}")
            ?? ['id' => $id];

        if (isset($response['paciente']['id'])) {
            session(["pacientes_cache.{$id}" => $response['paciente']]);
        }

        return view('pacientes.show', [
            'paciente' => $paciente,
            'expedientes' => $expedientes,
        ]);
    }
}
