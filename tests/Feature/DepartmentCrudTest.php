<?php

namespace Tests\Feature;

use App\Models\departments;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentCrudTest extends TestCase
{
    use RefreshDatabase;

    // Listado: el índice responde 200 y entrega los departamentos paginados.
    public function test_listadepartamentos(): void
    {
        $department = departments::create([
            'name' => 'Soporte',
            'building_floor' => 'Piso 2',
        ]);

        $response = $this->get(route('departments.index'));

        $response->assertStatus(200);
        $response->assertInertia(fn ($page) => $page
            ->component('Departamentos/Indice')
            ->has('departments.data', 1)
            ->where('departments.data.0.id', $department->id));
    }

    // Formulario de alta: responde 200 y renderiza la página React correcta.
    public function test_formcreate(): void
    {
        $response = $this->get(route('departments.create'));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page->component('Departamentos/Formulario'));
    }

    // Alta válida: redirige al listado, deja el mensaje flash y guarda en la base.
    public function test_create(): void
    {
        $response = $this->post(route('departments.store'), [
            'name' => 'Recursos Humanos',
            'building_floor' => 'Edificio A, Piso 1',
        ]);

        $response->assertRedirect(route('departments.index'));
        $response->assertSessionHas('message', 'Departamento creado correctamente.');

        $this->assertDatabaseHas('departments', [
            'name' => 'recursos humanos',
            'building_floor' => 'Edificio A, Piso 1',
        ]);
    }

    // Alta vacía: vuelve al formulario con errores de validación.
    public function test_createsindatos(): void
    {
        $response = $this->from(route('departments.create'))
            ->post(route('departments.store'), []);

        $response->assertRedirect(route('departments.create'));
        $response->assertSessionHasErrors(['name', 'building_floor']);
    }

    // Validación unique: no permite repetir el nombre del departamento.
    public function test_nameduplicados(): void
    {
        departments::create([
            'name' => 'Soporte',
            'building_floor' => 'Piso 2',
        ]);

        $response = $this->post(route('departments.store'), [
            'name' => 'soporte',
            'building_floor' => 'Piso 3',
        ]);

        $response->assertSessionHasErrors('name');
    }

    // Formulario de edición: carga el registro existente.
    public function test_puede_mostrar_el_formulario_de_edicion(): void
    {
        $department = departments::create([
            'name' => 'Soporte',
            'building_floor' => 'Piso 2',
        ]);

        $response = $this->get(route('departments.edit', $department->id));

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Departamentos/Formulario')
            ->where('department.id', $department->id)
            ->where('department.name', 'Soporte')
            ->where('department.building_floor', 'Piso 2'));
    }

    // Actualización: cambia el registro, redirige y no crea uno nuevo.
    public function test_puede_actualizar_un_departamento(): void
    {
        $department = departments::create([
            'name' => 'Soporte',
            'building_floor' => 'Piso 2',
        ]);

        $response = $this->put(route('departments.update', $department->id), [
            'name' => 'Soporte actualizado',
            'building_floor' => 'Piso 3',
        ]);

        $response->assertRedirect(route('departments.index'));
        $response->assertSessionHas('message', 'Departamento actualizado exitosamente.');

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'name' => 'Soporte actualizado',
            'building_floor' => 'Piso 3',
        ]);
        $this->assertDatabaseCount('departments', 1);
    }

    // Eliminación: borra el registro y redirige con mensaje.
    public function test_puede_eliminar_un_departamento(): void
    {
        $department = departments::create([
            'name' => 'Soporte',
            'building_floor' => 'Piso 2',
        ]);

        $response = $this->delete(route('departments.destroy', $department->id));

        $response->assertRedirect(route('departments.index'));
        $response->assertSessionHas('message', 'Departamento eliminado exitosamente');
        $this->assertDatabaseMissing('departments', ['id' => $department->id]);
    }

    // Un id que no existe responde 404.
    public function test_un_departamento_inexistente_devuelve_404_al_editar(): void
    {
        $response = $this->get(route('departments.edit', 999999));

        $response->assertNotFound();
    }
}
