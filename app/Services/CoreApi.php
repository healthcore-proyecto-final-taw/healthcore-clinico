<?php

namespace App\Services;

use App\Exceptions\CoreApiException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class CoreApi
{
    protected string $baseUrl;

    protected string $apiKey;

    protected int $timeout;

    protected bool $mock;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.core.url'), '/');
        $this->apiKey = (string) config('services.core.api_key');
        $this->timeout = (int) config('services.core.timeout', 10);
        $this->mock = (bool) config('services.core.mock', false);
    }

    /**
     * @param  array<string, mixed>  $query
     * @param  array<string, string>  $headers
     * @return array<string, mixed>
     */
    public function get(string $path, array $query = [], array $headers = []): array
    {
        return $this->request('GET', $path, $query, $headers);
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, string>  $headers
     * @return array<string, mixed>
     */
    public function post(string $path, array $data = [], array $headers = []): array
    {
        return $this->request('POST', $path, $data, $headers);
    }

    /**
     * Envía una petición al Nodo Central (Health-Core) adjuntando X-API-KEY y el Bearer token de sesión.
     *
     * @param  array<string, mixed>  $payload
     * @param  array<string, string>  $extraHeaders
     * @return array<string, mixed>
     */
    public function request(string $method, string $path, array $payload = [], array $extraHeaders = []): array
    {
        $method = strtoupper($method);
        $normalizedPath = '/'.ltrim($path, '/');

        if ($this->mock) {
            return $this->mockResponse($method, $normalizedPath, $payload);
        }

        $headers = array_merge([
            'Accept' => 'application/json',
            'X-API-KEY' => $this->apiKey,
        ], $extraHeaders);

        $token = session('medico_token');
        if (is_string($token) && $token !== '') {
            $headers['Authorization'] = 'Bearer '.$token;
        }

        $url = $this->baseUrl.$normalizedPath;

        try {
            $client = Http::withHeaders($headers)
                ->timeout($this->timeout)
                ->acceptJson();

            $response = match ($method) {
                'GET' => $client->get($url, $payload),
                'POST' => $client->post($url, $payload),
                'PUT' => $client->put($url, $payload),
                'PATCH' => $client->patch($url, $payload),
                'DELETE' => $client->delete($url, $payload),
                default => throw new CoreApiException("Método HTTP no soportado: {$method}", 500),
            };
        } catch (ConnectionException $e) {
            throw new CoreApiException(
                'No se pudo establecer comunicación con el núcleo central (Health-Core).',
                502
            );
        }

        return $this->handleResponse($response);
    }

    /**
     * Traduce códigos de error HTTP del núcleo (401, 422, 502, etc.) a mensajes claros para la UI.
     *
     * @return array<string, mixed>
     */
    protected function handleResponse(Response $response): array
    {
        $body = $response->json();
        $data = is_array($body) ? $body : [];

        if ($response->successful()) {
            return $data;
        }

        $status = $response->status();
        $coreMessage = is_string($data['message'] ?? null)
            ? $data['message']
            : (is_string($data['error'] ?? null) ? $data['error'] : null);

        if ($status === 401) {
            session()->forget(['medico_token', 'medico_data', 'nodo_data']);

            throw new CoreApiException(
                $coreMessage ?? 'Sesión expirada o credenciales inválidas. Inicia sesión nuevamente.',
                401
            );
        }

        if ($status === 422) {
            $errors = is_array($data['errors'] ?? null) ? $data['errors'] : [];

            throw new CoreApiException(
                $coreMessage ?? 'Los datos enviados no son válidos.',
                422,
                $errors
            );
        }

        if ($status === 403) {
            throw new CoreApiException(
                $coreMessage ?? 'Este nodo clínico o médico no tiene permisos para realizar esta acción.',
                403
            );
        }

        if ($status === 404) {
            throw new CoreApiException(
                $coreMessage ?? 'No se encontró el recurso solicitado en el núcleo central.',
                404
            );
        }

        if ($status === 409) {
            throw new CoreApiException(
                $coreMessage ?? 'Conflicto al procesar la operación en el núcleo central.',
                409
            );
        }

        if ($status >= 500) {
            throw new CoreApiException(
                'El núcleo central presentó un error interno o no está disponible (502).',
                502
            );
        }

        throw new CoreApiException(
            $coreMessage ?? "Error inesperado al comunicarse con el núcleo (HTTP {$status}).",
            $status
        );
    }

    /**
     * Respuestas de ejemplo basadas en el contrato para trabajar sin el núcleo en línea (CORE_MOCK=true).
     *
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    protected function mockResponse(string $method, string $path, array $payload): array
    {
        if ($method === 'GET' && $path === '/nodos/me') {
            return [
                'id' => 2,
                'nombre' => 'Centro Clínico Norte',
                'tipo' => 'clinico',
            ];
        }

        if ($method === 'POST' && $path === '/auth/medicos/login') {
            $email = $payload['email'] ?? $payload['correo'] ?? '';
            if ($email === '' || ($payload['password'] ?? '') === '') {
                throw new CoreApiException('Correo y contraseña obligatorios.', 422, [
                    'correo' => ['Ingresa tu correo electrónico.'],
                ]);
            }

            return [
                'token' => 'mock-token-medico-'.Str::random(16),
                'medico' => [
                    'id' => 1,
                    'nombre' => 'Dra. Sofía Mendoza',
                    'email' => $email,
                    'cedula' => 'MED-849201',
                ],
            ];
        }

        if ($method === 'GET' && $path === '/pacientes') {
            $curp = strtoupper((string) ($payload['curp'] ?? ''));

            if ($curp === '') {
                throw new CoreApiException('No se encontró ningún paciente con ese CURP.', 404);
            }

            return [
                'id' => 10,
                'nombre' => 'Juan Carlos Pérez López',
                'curp' => $curp,
                'cobertura' => 1500.00,
            ];
        }

        if ($method === 'POST' && $path === '/pacientes') {
            return [
                'id' => random_int(11, 999),
                'nombre' => $payload['nombre'] ?? 'Paciente Nuevo',
                'curp' => strtoupper((string) ($payload['curp'] ?? '')),
                'cobertura' => (float) ($payload['cobertura'] ?? 0),
            ];
        }

        if ($method === 'GET' && preg_match('#^/pacientes/\d+/expedientes$#', $path)) {
            return [
                'data' => [
                    [
                        'id' => 101,
                        'motivo' => 'Dolor de cabeza persistente',
                        'diagnostico' => 'Migraña tensional',
                        'notas' => 'Se recomienda hidratación y reposo.',
                        'created_at' => now()->subDays(5)->toIso8601String(),
                    ],
                ],
            ];
        }

        if ($method === 'POST' && $path === '/expedientes') {
            return [
                'id' => random_int(102, 999),
                'paciente_id' => $payload['paciente_id'] ?? 10,
                'motivo' => $payload['motivo'] ?? '',
                'diagnostico' => $payload['diagnostico'] ?? '',
                'notas' => $payload['notas'] ?? '',
                'created_at' => now()->toIso8601String(),
            ];
        }

        if ($method === 'GET' && $path === '/medicamentos') {
            return [
                'data' => [
                    ['id' => 1, 'clave' => 'MED-001', 'nombre' => 'Paracetamol 500mg', 'controlado' => false, 'precio' => 45.00],
                    ['id' => 2, 'clave' => 'MED-002', 'nombre' => 'Amoxicilina 500mg', 'controlado' => false, 'precio' => 120.00],
                    ['id' => 3, 'clave' => 'CTRL-010', 'nombre' => 'Clonazepam 2mg', 'controlado' => true, 'precio' => 280.00],
                    ['id' => 4, 'clave' => 'CTRL-022', 'nombre' => 'Tramadol 50mg', 'controlado' => true, 'precio' => 310.00],
                ],
            ];
        }

        if ($method === 'POST' && $path === '/recetas') {
            return [
                'id' => random_int(500, 999),
                'folio' => 'HC-'.strtoupper(Str::random(6)),
                'codigo_verificacion' => strtoupper(Str::random(6)),
                'estado' => 'vigente',
                'vence_en' => now()->addDays(7)->toDateString(),
            ];
        }

        if ($method === 'POST' && preg_match('#^/pacientes/\d+/recargas$#', $path)) {
            return [
                'paciente_id' => 10,
                'monto' => (float) ($payload['monto'] ?? 0),
                'cobertura_actual' => 1500.00 + (float) ($payload['monto'] ?? 0),
            ];
        }

        return [];
    }
}
