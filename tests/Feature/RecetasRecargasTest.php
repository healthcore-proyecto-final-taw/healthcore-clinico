<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class RecetasRecargasTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.core.url' => 'http://core.test/api',
            'services.core.api_key' => 'test-clinico-key',
            'services.core.mock' => false,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function medicoSession(): array
    {
        return [
            'medico_token' => 'jwt-medico-123',
            'medico_data' => ['id' => 1, 'nombre' => 'Dra. Sofía Mendoza'],
            'nodo_data' => ['id' => 2, 'nombre' => 'Centro Clínico Norte'],
            'pacientes_cache' => [
                10 => [
                    'id' => 10,
                    'nombre' => 'Juan Carlos Pérez',
                    'curp' => 'PELJ900101HDFRRL01',
                    'cobertura' => 1500.00,
                ],
            ],
        ];
    }

    public function test_receta_create_lists_medicamentos_and_marks_controlados(): void
    {
        Http::fake([
            'http://core.test/api/medicamentos' => Http::response([
                'data' => [
                    ['id' => 1, 'clave' => 'MED-001', 'nombre' => 'Paracetamol 500mg', 'controlado' => false, 'precio' => 45],
                    ['id' => 3, 'clave' => 'CTRL-010', 'nombre' => 'Clonazepam 2mg', 'controlado' => true, 'precio' => 280],
                ],
            ], 200),
            'http://core.test/api/pacientes/10/expedientes' => Http::response([
                'data' => [
                    ['id' => 55, 'diagnostico' => 'Ansiedad leve', 'created_at' => '2026-11-28T10:00:00Z'],
                ],
            ], 200),
        ]);

        $response = $this->withSession($this->medicoSession())
            ->get('/pacientes/10/recetas/crear');

        $response->assertOk();
        $response->assertSee('Paracetamol 500mg');
        $response->assertSee('Clonazepam 2mg');
        $response->assertSee('Controlado');
    }

    public function test_store_receta_shows_folio_and_verification_code(): void
    {
        Http::fake([
            'http://core.test/api/recetas' => Http::response([
                'id' => 501,
                'folio' => 'HC-9912AB',
                'codigo_verificacion' => 'X7K9P2',
                'estado' => 'vigente',
                'vence_en' => '2026-12-05',
            ], 201),
        ]);

        $response = $this->withSession($this->medicoSession())
            ->post('/pacientes/10/recetas', [
                'expediente_id' => 55,
                'cantidades' => [
                    1 => 2,
                    3 => 0,
                ],
            ]);

        $response->assertRedirect(route('recetas.emitida', 10));

        Http::assertSent(function ($request) {
            return $request->url() === 'http://core.test/api/recetas'
                && $request['paciente_id'] === 10
                && $request['expediente_id'] === 55
                && count($request['items']) === 1
                && $request['items'][0]['medicamento_id'] === 1
                && $request['items'][0]['cantidad'] === 2;
        });

        $emitida = $this->get(route('recetas.emitida', 10));
        $emitida->assertOk();
        $emitida->assertSee('HC-9912AB');
        $emitida->assertSee('X7K9P2');
    }

    public function test_store_receta_requires_at_least_one_quantity_above_zero(): void
    {
        Http::fake();

        $response = $this->withSession($this->medicoSession())
            ->from('/pacientes/10/recetas/crear')
            ->post('/pacientes/10/recetas', [
                'cantidades' => [1 => 0, 2 => 0],
            ]);

        $response->assertRedirect('/pacientes/10/recetas/crear');
        $response->assertSessionHas('error');
        Http::assertNothingSent();
    }

    public function test_recarga_sends_idempotency_key_and_updates_cobertura(): void
    {
        Http::fake([
            'http://core.test/api/pacientes/10/recargas' => Http::response([
                'paciente_id' => 10,
                'monto' => 500,
                'cobertura_actual' => 2000.00,
            ], 200),
        ]);

        $createResponse = $this->withSession($this->medicoSession())
            ->get('/pacientes/10/recargas/crear');
        $createResponse->assertOk();
        $createResponse->assertSee('idempotency_key');

        $response = $this->withSession($this->medicoSession())
            ->post('/pacientes/10/recargas', [
                'monto' => 500,
                'idempotency_key' => 'idem-uuid-12345',
            ]);

        $response->assertRedirect(route('pacientes.show', 10));
        $response->assertSessionHas('success');
        $this->assertEquals(2000.0, session('pacientes_cache.10.cobertura'));

        Http::assertSent(function ($request) {
            return $request->url() === 'http://core.test/api/pacientes/10/recargas'
                && $request->hasHeader('Idempotency-Key', 'idem-uuid-12345')
                && (float) $request['monto'] === 500.0;
        });
    }
}
