<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AuthTest extends TestCase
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

    public function test_panel_requires_authenticated_medico(): void
    {
        $response = $this->get('/panel');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
    }

    public function test_medico_can_login_and_access_panel(): void
    {
        Http::fake([
            'http://core.test/api/auth/medicos/login' => Http::response([
                'token' => 'jwt-medico-123',
                'medico' => [
                    'id' => 1,
                    'nombre' => 'Dra. Sofía Mendoza',
                    'correo' => 'sofia@healthcore.test',
                ],
            ], 200),
            'http://core.test/api/nodos/me' => Http::response([
                'id' => 2,
                'nombre' => 'Centro Clínico Norte',
                'tipo' => 'clinico',
            ], 200),
        ]);

        $response = $this->post('/login', [
            'correo' => 'sofia@healthcore.test',
            'password' => 'secreto123',
        ]);

        $response->assertRedirect(route('panel'));
        $this->assertSame('jwt-medico-123', session('medico_token'));
        $this->assertSame('Centro Clínico Norte', session('nodo_data.nombre'));

        $panelResponse = $this->get('/panel');
        $panelResponse->assertOk();
        $panelResponse->assertSee('Dra. Sofía Mendoza');
        $panelResponse->assertSee('Centro Clínico Norte');
    }

    public function test_invalid_credentials_return_error(): void
    {
        Http::fake([
            'http://core.test/api/auth/medicos/login' => Http::response([
                'message' => 'Credenciales incorrectas.',
            ], 401),
        ]);

        $response = $this->from('/login')->post('/login', [
            'correo' => 'sofia@healthcore.test',
            'password' => 'incorrecta',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('error', 'Credenciales incorrectas.');
        $this->assertNull(session('medico_token'));
    }

    public function test_medico_can_logout(): void
    {
        $response = $this->withSession([
            'medico_token' => 'jwt-medico-123',
            'medico_data' => ['nombre' => 'Dra. Sofía Mendoza'],
        ])->post('/logout');

        $response->assertRedirect(route('login'));
        $this->assertNull(session('medico_token'));
    }
}
