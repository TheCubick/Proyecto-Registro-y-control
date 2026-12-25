<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\Departments\StoreDepartmentRequest;
use App\Models\departments;
use App\service\departments\DepartmentService;
use App\Http\Requests\Departments\UpdateDepartmentRequest;

/**
 * Controlador del módulo de departamentos (rutas `departments.*`).
 *
 * Recibe las peticiones, delega la validación a las FormRequests y la persistencia
 * a DepartmentService, y responde con vistas Blade o redirecciones con mensaje flash.
 */
class Departmentscontroller extends Controller
{
    private DepartmentService $departmentService;

    /**
     * @param  DepartmentService  $departmentService  Servicio inyectado por el contenedor de Laravel.
     */
    public function __construct(DepartmentService $departmentService)
    {
        $this->departmentService = $departmentService;
    }

    /**
     * Lista los departamentos, 32 por página.
     *
     * @return \Illuminate\View\View Vista `departamentos.indice` con la variable `departments`.
     */
    public function index()
    {
        // Consulta directa al modelo (aún no pasa por el servicio), 32 por página.
        $departments = departments::paginate(32);
        // Responde con la vista Blade indicada y le pasa los datos.
        return view('departamentos.indice', compact('departments'));
    }

    /**
     * Muestra el formulario de alta.
     *
     * @return \Illuminate\View\View Vista `departamentos.formulario`.
     */
    public function create()
    {
        // Responde con la vista Blade indicada y le pasa los datos.
        return view('departamentos.formulario');
    }

    /**
     * Guarda un nuevo departamento.
     *
     * @param  StoreDepartmentRequest  $request  Petición ya validada.
     * @return \Illuminate\Http\RedirectResponse Redirección a `departments.index` con mensaje flash.
     */
    public function store(StoreDepartmentRequest $request)
    {
        // Los datos ya llegan validados por la FormRequest; el servicio los guarda.
        $this->departmentService->create($request->validated());

        return redirect()->route('departments.index')->with('message', 'Departamento creado correctamente.');
    }

    /**
     * Pendiente de implementar: la ruta `departments.show` existe pero no devuelve una vista.
     *
     * @param  string  $id
     * @return void
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Muestra el formulario de edición.
     *
     * @param  int  $id
     * @return \Illuminate\View\View Vista `departamentos.formulario` con la variable `department`.
     */
    public function edit(int $id)
    {
        $department = $this->departmentService->find($id);
        // Responde con la vista Blade indicada y le pasa los datos.
        return view('departamentos.formulario', compact('department'));
    }

    /**
     * Actualiza un departamento.
     *
     * @param  UpdateDepartmentRequest  $request  Petición ya validada.
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse Redirección a `departments.index` con mensaje flash.
     */
    public function update(UpdateDepartmentRequest $request, int $id)
    {
        // Actualiza el registro con los datos ya validados.
        $this->departmentService->update($id, $request->validated());

        return redirect()->route('departments.index')->with('message', 'Departamento actualizado exitosamente.');
    }

    /**
     * Elimina un departamento.
     *
     * @param  string  $id
     * @return \Illuminate\Http\RedirectResponse Redirección a `departments.index` con mensaje flash.
     */
    public function destroy(string $id)
    {
        // Elimina el registro mediante el servicio (sus visitas caen en cascada).
        $this->departmentService->delete($id);
        return redirect()->route('departments.index')->with('message', 'Departamento eliminado exitosamente');
    }
}
