<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PacientesExpedientesTest extends TestCase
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
        ];
    }

    public function test_pacientes_requires_authentication(): void
    {
        $this->get('/pacientes')->assertRedirect(route('login'));
    }

    public function test_search_patient_by_curp_displays_patient(): void
    {
        Http::fake([
            'http://core.test/api/pacientes*' => Http::response([
                'id' => 10,
                'nombre' => 'Juan Carlos Pérez',
                'curp' => 'PELJ900101HDFRRL01',
                'cobertura' => 1500,
            ], 200),
        ]);

        $response = $this->withSession($this->medicoSession())
            ->get('/pacientes?curp=pelj900101hdfrrl01');

        $response->assertOk();
        $response->assertSee('Juan Carlos Pérez');
        $response->assertSee('PELJ900101HDFRRL01');
    }

    public function test_search_patient_not_found_offers_registration(): void
    {
        Http::fake([
            'http://core.test/api/pacientes*' => Http::response([
                'message' => 'Paciente no encontrado.',
            ], 404),
        ]);

        $response = $this->withSession($this->medicoSession())
            ->get('/pacientes?curp=XXXX900101HDFRRL01');

        $response->assertOk();
        $response->assertSee('Registrar con este CURP');
    }

    public function test_register_patient_redirects_to_profile(): void
    {
        Http::fake([
            'http://core.test/api/pacientes' => Http::response([
                'id' => 25,
                'nombre' => 'Ana María Torres',
                'curp' => 'TORA920315MDFRRL02',
                'cobertura' => 500,
            ], 201),
            'http://core.test/api/pacientes/25/expedientes' => Http::response([
                'data' => [],
            ], 200),
        ]);

        $response = $this->withSession($this->medicoSession())
            ->post('/pacientes', [
                'nombre' => 'Ana María Torres',
                'curp' => 'tora920315mdfrrl02',
                'cobertura' => 500,
            ]);

        $response->assertRedirect(route('pacientes.show', 25));

        $this->get(route('pacientes.show', 25))
            ->assertOk()
            ->assertSee('Ana María Torres');
    }

    public function test_store_expediente_posts_to_core_and_redirects(): void
    {
        Http::fake([
            'http://core.test/api/expedientes' => Http::response([
                'id' => 77,
                'paciente_id' => 10,
                'motivo' => 'Fiebre y tos',
                'diagnostico' => 'Infección respiratoria',
                'notas' => 'Reposo 3 días',
            ], 201),
        ]);

        $response = $this->withSession(array_merge($this->medicoSession(), [
            'pacientes_cache' => [
                10 => ['id' => 10, 'nombre' => 'Juan Carlos Pérez', 'curp' => 'PELJ900101HDFRRL01'],
            ],
        ]))->post('/pacientes/10/expedientes', [
            'motivo' => 'Fiebre y tos',
            'diagnostico' => 'Infección respiratoria',
            'notas' => 'Reposo 3 días',
        ]);

        $response->assertRedirect(route('pacientes.show', 10));
        $response->assertSessionHas('success');

        Http::assertSent(function ($request) {
            return $request->url() === 'http://core.test/api/expedientes'
                && $request['paciente_id'] === 10
                && $request['motivo'] === 'Fiebre y tos'
                && $request['diagnostico'] === 'Infección respiratoria';
        });
    }
}
