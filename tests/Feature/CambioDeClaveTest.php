<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CambioDeClaveTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $estudiante;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
        $this->admin = User::where('email', 'admin@uees.edu.ec')->first();
        $this->estudiante = User::where('email', 'estudiante@uees.edu.ec')->first();
    }

    private function restablecerEstudiante(): void
    {
        $this->actingAs($this->admin)->post(route('administracion.cuentas.restablecer', $this->estudiante))
            ->assertSessionHas('exito', fn ($m) => str_contains($m, 'volvió a ser su código estudiantil (2026000001)'));
        auth()->logout();
    }

    public function test_restablecer_vuelve_la_contrasena_del_estudiante_a_su_codigo(): void
    {
        $this->restablecerEstudiante();

        $this->estudiante->refresh();
        $this->assertTrue(Hash::check('2026000001', $this->estudiante->password));
        $this->assertTrue($this->estudiante->debe_cambiar_clave);

        $this->post('/login', ['email' => 'estudiante@uees.edu.ec', 'password' => 'password123'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => 'estudiante@uees.edu.ec', 'password' => '2026000001'])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($this->estudiante);
    }

    public function test_mientras_no_cambie_la_contrasena_no_puede_usar_el_sistema(): void
    {
        $this->restablecerEstudiante();
        $this->actingAs($this->estudiante->fresh());

        foreach (['/dashboard', route('estudiante.catalogo'), route('notificaciones.index')] as $url) {
            $this->get($url)->assertRedirect(route('clave.editar'));
        }

        $this->postJson('/chatbot/mensaje', ['version' => 3, 'texto' => 'requisitos'])->assertForbidden();

        $this->get(route('clave.editar'))->assertOk()
            ->assertSee('Crea tu contraseña')
            ->assertDontSee('Contraseña actual')
            ->assertDontSee('href="'.route('clave.editar').'"', false)
            ->assertDontSee('data-campana-notificaciones', false);

        $this->post(route('logout'))->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_la_nueva_contrasena_no_puede_ser_el_codigo_ni_corta_ni_distinta_al_repetirla(): void
    {
        $this->restablecerEstudiante();
        $usuario = $this->estudiante->fresh();

        $this->actingAs($usuario)->put(route('clave.actualizar'), ['clave' => '2026000001', 'clave_confirmation' => '2026000001'])
            ->assertSessionHasErrors(['clave' => 'La nueva contraseña debe ser distinta a tu código y a la contraseña actual.']);
        $this->actingAs($usuario)->put(route('clave.actualizar'), ['clave' => 'corta', 'clave_confirmation' => 'corta'])
            ->assertSessionHasErrors(['clave' => 'La contraseña debe tener al menos 8 caracteres.']);
        $this->actingAs($usuario)->put(route('clave.actualizar'), ['clave' => 'MiClaveNueva1', 'clave_confirmation' => 'OtraClave22'])
            ->assertSessionHasErrors(['clave' => 'Las dos contraseñas no coinciden.']);

        $this->assertTrue($usuario->fresh()->debe_cambiar_clave);
    }

    public function test_al_crear_su_contrasena_entra_a_su_pantalla_y_el_codigo_deja_de_servir(): void
    {
        $this->restablecerEstudiante();
        $usuario = $this->estudiante->fresh();

        $this->actingAs($usuario)->put(route('clave.actualizar'), ['clave' => 'MiClaveNueva2026', 'clave_confirmation' => 'MiClaveNueva2026'])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))->assertRedirect(route('estudiante.catalogo'));
        $this->get(route('estudiante.catalogo'))->assertOk()->assertSee('Tu contraseña se guardó.')->assertSee('data-campana-notificaciones', false);

        $usuario->refresh();
        $this->assertFalse($usuario->debe_cambiar_clave);
        $this->assertTrue(Hash::check('MiClaveNueva2026', $usuario->password));

        $this->post(route('logout'));
        $this->post('/login', ['email' => 'estudiante@uees.edu.ec', 'password' => '2026000001'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => 'estudiante@uees.edu.ec', 'password' => 'MiClaveNueva2026']);
        $this->assertAuthenticatedAs($usuario);
    }

    public function test_cambiar_la_contrasena_por_voluntad_pide_la_actual(): void
    {
        $this->actingAs($this->estudiante)->get(route('estudiante.catalogo'))->assertSee('href="'.route('clave.editar').'"', false);
        $this->actingAs($this->estudiante)->get(route('clave.editar'))->assertOk()->assertSee('Contraseña actual');

        $this->actingAs($this->estudiante)->put(route('clave.actualizar'), ['clave' => 'MiClaveNueva2026', 'clave_confirmation' => 'MiClaveNueva2026'])
            ->assertSessionHasErrors(['clave_actual' => 'Escribe tu contraseña actual.']);
        $this->actingAs($this->estudiante)->put(route('clave.actualizar'), ['clave_actual' => 'equivocada', 'clave' => 'MiClaveNueva2026', 'clave_confirmation' => 'MiClaveNueva2026'])
            ->assertSessionHasErrors(['clave_actual' => 'La contraseña actual no es correcta.']);
        $this->actingAs($this->estudiante)->put(route('clave.actualizar'), ['clave_actual' => 'password123', 'clave' => 'password123', 'clave_confirmation' => 'password123'])
            ->assertSessionHasErrors('clave');

        $this->actingAs($this->estudiante)->put(route('clave.actualizar'), ['clave_actual' => 'password123', 'clave' => 'MiClaveNueva2026', 'clave_confirmation' => 'MiClaveNueva2026'])
            ->assertSessionHasNoErrors();
        $this->assertTrue(Hash::check('MiClaveNueva2026', $this->estudiante->fresh()->password));
    }

    public function test_restablecer_al_personal_da_una_contrasena_temporal_que_sirve_una_vez(): void
    {
        $director = User::where('email', 'director@uees.edu.ec')->first();

        $this->actingAs($this->admin)->post(route('administracion.cuentas.restablecer', $director))
            ->assertSessionHas('exito', fn ($m) => str_contains($m, 'Contraseña temporal de director@uees.edu.ec'));
        preg_match('/: (\S+) —/', session('exito'), $temporal);
        auth()->logout();

        $this->assertMatchesRegularExpression('/^[a-km-zA-HJ-NP-Z2-9]{10}$/', $temporal[1]);
        $this->post('/login', ['email' => 'director@uees.edu.ec', 'password' => 'password123'])->assertSessionHasErrors('email');
        $this->post('/login', ['email' => 'director@uees.edu.ec', 'password' => $temporal[1]]);
        $this->assertAuthenticatedAs($director);
        $this->get('/revision/director')->assertRedirect(route('clave.editar'));

        $this->put(route('clave.actualizar'), ['clave' => 'ClaveDirector2026', 'clave_confirmation' => 'ClaveDirector2026'])->assertSessionHasNoErrors();
        $this->get(route('dashboard'))->assertRedirect(route('revision.director'));
    }

    public function test_solo_el_admin_restablece_y_no_a_si_mismo_ni_a_cuentas_desactivadas(): void
    {
        $asistente = User::where('email', 'asistente@uees.edu.ec')->first();

        $this->actingAs($asistente)->post(route('administracion.cuentas.restablecer', $this->estudiante))->assertForbidden();
        $this->actingAs($this->estudiante)->post(route('administracion.cuentas.restablecer', $asistente))->assertForbidden();

        $this->actingAs($this->admin)->post(route('administracion.cuentas.restablecer', $this->admin))->assertSessionHas('error');
        $this->assertFalse($this->admin->fresh()->debe_cambiar_clave);

        $this->estudiante->update(['activo' => false]);
        $this->actingAs($this->admin)->post(route('administracion.cuentas.restablecer', $this->estudiante))->assertSessionHas('error');
        $this->assertFalse($this->estudiante->fresh()->debe_cambiar_clave);
    }
}
