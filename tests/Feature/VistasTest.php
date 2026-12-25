<?php

namespace Tests\Feature;

use App\Models\departments;
use App\Models\User;
use App\Models\visitors;
use App\Models\visits;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Contenido de las vistas Blade que no cubren los tests de cada CRUD.
 */
class VistasTest extends TestCase
{
    use RefreshDatabase;

    // Crea una visita con sus relaciones; permite cambiar cualquier campo.
    private function crearVisita(array $datos = []): visits
    {
        return visits::create([
            'visitor_id' => visitors::create(['full_name' => 'Pablo Garcia', 'identification_number' => 'vst-1111'])->id,
            'department_id' => departments::create(['name' => 'Sistemas', 'building_floor' => 'Planta baja'])->id,
            'user_id' => User::factory()->create(['name' => 'Ana Guardia'])->id,
            'reason' => 'Mantenimiento',
            'entry_time' => now()->subMinutes(135),
            'status' => 'dentro',
            ...$datos,
        ]);
    }

    // Listados vacíos: invitan a crear el primer registro.
    public function test_los_listados_vacios_muestran_el_estado_vacio(): void
    {
        $this->get(route('departments.index'))->assertSee('Aún no hay departamentos registrados');
        $this->get(route('visitors.index'))->assertSee('Aún no hay visitantes registrados');
        $this->get(route('visits.index'))->assertSee('Aún no hay visitas registradas');
        $this->get(route('users.index'))->assertSee('Aún no hay usuarios registrados');
    }

    // Más de 32 registros: aparece la paginación con el resumen.
    public function test_el_listado_se_pagina(): void
    {
        visitors::factory()->count(33)->create();

        $this->get(route('visitors.index', ['page' => 2]))
            ->assertOk()
            ->assertSeeInOrder(['33–33', '33', 'visitantes', 'Página anterior']);
    }

    // Ficha del visitante: avisa si no tiene teléfono.
    public function test_ficha_de_visitante(): void
    {
        $visita = $this->crearVisita();

        $this->get(route('visitors.show', $visita->visitor_id))
            ->assertViewIs('visitantes.detalle')
            ->assertSeeInOrder(['Pablo Garcia', 'vst-1111', 'No registrado']);
    }

    // Ficha de una visita en curso: sin gafete, sin salida y con el tiempo transcurrido.
    public function test_ficha_de_visita_en_curso(): void
    {
        $this->freezeTime();
        $visita = $this->crearVisita();

        $this->get(route('visits.show', $visita->id))
            ->assertViewIs('visitas.detalle')
            ->assertSee('En edificio')
            ->assertSee('No asignado')
            ->assertSee('Sin salida registrada')
            ->assertSeeInOrder(['Tiempo en el edificio:', '2 h 15 min']);
    }

    // El formulario de edición muestra la misma hora que está guardada, sin desfase de zona horaria.
    public function test_editar_visita_conserva_la_hora(): void
    {
        $visita = $this->crearVisita(['entry_time' => '2026-10-19 10:30:00']);

        $this->get(route('visits.edit', $visita->id))->assertSee('value="2026-10-19T10:30"', false);
        $this->get(route('visits.show', $visita->id))->assertSee('19 oct 2026, 10:30 a.m.');
    }

    // Tras un error, el asistente recupera lo escrito y recibe los errores del servidor.
    public function test_el_asistente_recupera_los_datos_con_error(): void
    {
        $this->followingRedirects()
            ->from(route('visits.create'))
            ->post(route('visits.store'), ['reason' => 'Entrega de paquete'])
            ->assertViewIs('visitas.formulario')
            ->assertSee('Entrega de paquete')
            ->assertSee('campos por corregir');
    }

    // Tras un error, los formularios muestran el mensaje y conservan los demás campos.
    public function test_el_formulario_muestra_el_error_y_conserva_los_datos(): void
    {
        departments::create(['name' => 'Soporte', 'building_floor' => 'Piso 2']);

        $this->followingRedirects()
            ->from(route('departments.create'))
            ->post(route('departments.store'), ['name' => 'soporte', 'building_floor' => 'Piso 9'])
            ->assertSee('Este departamento ya existe.')
            ->assertSee('value="Piso 9"', false)
            ->assertSee('Hay 1 campo por corregir.');
    }

    // El mensaje flash del controlador se ve en la página siguiente.
    public function test_el_aviso_de_exito_se_muestra(): void
    {
        $this->followingRedirects()
            ->post(route('departments.store'), ['name' => 'Archivo', 'building_floor' => 'Sótano'])
            ->assertSee('Departamento creado correctamente.');
    }

    // Los datos del usuario se escapan: no se puede inyectar HTML.
    public function test_los_datos_se_escapan(): void
    {
        departments::create(['name' => '<script>alert(1)</script>', 'building_floor' => 'Piso 1']);

        $this->get(route('departments.index'))->assertDontSee('<script>alert(1)</script>', false);
    }

    // Vistas de usuarios: listado, alta, ficha y edición.
    public function test_vistas_de_usuarios(): void
    {
        $user = User::factory()->create(['name' => 'Ana Guardia']);

        $this->get(route('users.index'))->assertViewIs('usuarios.indice')->assertSee('Ana Guardia');
        $this->get(route('users.create'))->assertViewIs('usuarios.formulario')->assertSee('Nuevo usuario');
        $this->get(route('users.show', $user->id))->assertViewIs('usuarios.detalle')->assertSee($user->email);
        $this->get(route('users.edit', $user->id))->assertViewIs('usuarios.formulario')->assertSee('Editar usuario');
    }

    // Al editar un usuario, la contraseña vacía conserva la actual.
    public function test_editar_usuario_sin_contrasena_conserva_la_actual(): void
    {
        $user = User::factory()->create();

        $this->put(route('users.update', $user->id), ['name' => 'Nombre nuevo', 'email' => $user->email, 'password' => ''])
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Nombre nuevo', 'password' => $user->password]);
    }
}
