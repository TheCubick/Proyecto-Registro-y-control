<?php

namespace App\Http\Controllers;

use App\Http\Requests\Visits\StoreVisitRequest;
use App\Http\Requests\Visits\UpdateVisitRequest;
use App\Models\departments;
use App\Models\User;
use App\Models\visitors;
use App\service\visits\VisitService;

/**
 * Controlador del módulo de visitas (rutas `visits.*`).
 *
 * Delega la validación a las FormRequests y la persistencia a VisitService.
 * Los formularios reciben los catálogos de visitantes, departamentos y usuarios.
 */
class VisitController extends Controller
{
    /**
     * @param  VisitService  $visitService  Servicio inyectado por el contenedor de Laravel.
     */
    public function __construct(private VisitService $visitService)
    {
    }

    /**
     * Lista las visitas con sus relaciones, 32 por página.
     *
     * @return \Illuminate\View\View Vista `visitas.indice` con la variable `visits`.
     */
    public function index()
    {
        // Consulta paginada con visitante, departamento y usuario cargados.
        $visits = $this->visitService->getAll();

        // Responde con la vista Blade indicada y le pasa los datos.
        return view('visitas.indice', compact('visits'));
    }

    /**
     * Muestra el formulario de alta con los catálogos ordenados alfabéticamente.
     *
     * @return \Illuminate\View\View Vista `visitas.formulario` con `visitors`, `departments` y `users`.
     */
    public function create()
    {
        // Responde con la vista Blade indicada y le pasa los datos.
        return view('visitas.formulario', [
            // Catálogo de visitantes para el select del formulario.
            'visitors' => visitors::orderBy('full_name')->get(),
            // Catálogo de departamentos para el select del formulario.
            'departments' => departments::orderBy('name')->get(),
            // Catálogo de usuarios (operadores) para el select del formulario.
            'users' => User::orderBy('name')->get(),
        ]);
    }

    /**
     * Registra una nueva visita.
     *
     * @param  StoreVisitRequest  $request  Petición ya validada.
     * @return \Illuminate\Http\RedirectResponse Redirección a `visits.index` con mensaje flash.
     */
    public function store(StoreVisitRequest $request)
    {
        // Los datos ya llegan validados por la FormRequest; el servicio los guarda.
        $this->visitService->create($request->validated());

        // Redirige al listado y deja un mensaje flash que la plantilla muestra como aviso.
        return redirect()
            ->route('visits.index')
            ->with('message', 'Visita creada correctamente.');
    }

    /**
     * Muestra el detalle de una visita.
     *
     * @param  int  $id
     * @return \Illuminate\View\View Vista `visitas.detalle` con la variable `visit`.
     */
    public function show(int $id)
    {
        // Busca la visita con sus relaciones; si no existe responde 404.
        $visit = $this->visitService->find($id);

        // Responde con la vista Blade indicada y le pasa los datos.
        return view('visitas.detalle', compact('visit'));
    }

    /**
     * Muestra el formulario de edición con la visita y los catálogos.
     *
     * @param  int  $id
     * @return \Illuminate\View\View Vista `visitas.formulario`.
     */
    public function edit(int $id)
    {
        // Busca la visita con sus relaciones; si no existe responde 404.
        $visit = $this->visitService->find($id);

        // Responde con la vista Blade indicada y le pasa los datos.
        return view('visitas.formulario', [
            'visit' => $visit,
            // Catálogo de visitantes para el select del formulario.
            'visitors' => visitors::orderBy('full_name')->get(),
            // Catálogo de departamentos para el select del formulario.
            'departments' => departments::orderBy('name')->get(),
            // Catálogo de usuarios (operadores) para el select del formulario.
            'users' => User::orderBy('name')->get(),
        ]);
    }

    /**
     * Actualiza una visita (incluida la hora de salida y el estado).
     *
     * @param  UpdateVisitRequest  $request  Petición ya validada.
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse Redirección a `visits.index` con mensaje flash.
     */
    public function update(UpdateVisitRequest $request, int $id)
    {
        // Actualiza el registro con los datos ya validados.
        $this->visitService->update($id, $request->validated());

        // Redirige al listado y deja un mensaje flash que la plantilla muestra como aviso.
        return redirect()
            ->route('visits.index')
            ->with('message', 'Visita actualizada correctamente.');
    }

    /**
     * Elimina una visita.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse Redirección a `visits.index` con mensaje flash.
     */
    public function destroy(int $id)
    {
        // Elimina el registro mediante el servicio.
        $this->visitService->delete($id);

        // Redirige al listado y deja un mensaje flash que la plantilla muestra como aviso.
        return redirect()
            ->route('visits.index')
            ->with('message', 'Visita eliminada correctamente.');
    }
}
