<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RutaBaseTest extends TestCase
{
    use RefreshDatabase;

    private function bajoSolicitudes(): void
    {
        $this->withServerVariables([
            'SCRIPT_NAME' => '/solicitudes/index.php',
            'SCRIPT_FILENAME' => public_path('index.php'),
        ]);
    }

    public function test_el_login_arma_sus_enlaces_dentro_de_la_ruta(): void
    {
        $this->bajoSolicitudes();

        $html = $this->get('/solicitudes/login')->assertOk()->getContent();

        $this->assertStringContainsString('action="http://localhost/solicitudes/login"', $html);
        $this->assertStringContainsString('src="http://localhost/solicitudes/images/logo-uees.png"', $html);
        $this->assertStringContainsString('href="http://localhost/solicitudes/creditos"', $html);
        $this->assertDoesNotMatchRegularExpression('#(href|src|action)="http://localhost/(?!solicitudes/)#', $html);
    }

    public function test_sin_sesion_redirige_al_login_de_la_ruta(): void
    {
        $this->bajoSolicitudes();

        $this->get('/solicitudes/dashboard')->assertRedirect('http://localhost/solicitudes/login');
    }

    public function test_los_botones_del_chatbot_llevan_la_ruta(): void
    {
        $this->bajoSolicitudes();
        $this->actingAs(User::factory()->create());

        $this->postJson('/solicitudes/chatbot/mensaje', ['version' => 3, 'texto' => '¿Cómo va el estado de mi solicitud?'])
            ->assertOk()
            ->assertJsonPath('acciones.0.url', '/solicitudes/estudiante/solicitudes');
    }

    public function test_en_la_raiz_los_botones_del_chatbot_no_cambian(): void
    {
        $this->actingAs(User::factory()->create());

        $this->postJson('/chatbot/mensaje', ['version' => 3, 'texto' => '¿Cómo va el estado de mi solicitud?'])
            ->assertOk()
            ->assertJsonPath('acciones.0.url', '/estudiante/solicitudes');
    }
}
