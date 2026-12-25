<?php

namespace App\Http\Controllers;

use App\Http\Requests\Visitors\StoreVisitorRequest;
use App\Http\Requests\Visitors\UpdateVisitorRequest;
use App\service\visitors\VisitorService;

/**
 * Controlador del módulo de visitantes (rutas `visitors.*`).
 *
 * Delega la validación a las FormRequests y la persistencia a VisitorService.
 */
class VisitorController extends Controller
{
    /**
     * @param  VisitorService  $visitorService  Servicio inyectado por el contenedor de Laravel.
     */
    public function __construct(private VisitorService $visitorService)
    {
    }

    /**
     * Lista los visitantes, 32 por página.
     *
     * @return \Illuminate\View\View Vista `visitantes.indice` con la variable `visitors`.
     */
    public function index()
    {
        // Consulta paginada (32 por página) a través del servicio.
        $visitors = $this->visitorService->getAll();

        // Responde con la vista Blade indicada y le pasa los datos.
        return view('visitantes.indice', compact('visitors'));
    }

    /**
     * Muestra el formulario de alta.
     *
     * @return \Illuminate\View\View Vista `visitantes.formulario`.
     */
    public function create()
    {
        // Responde con la vista Blade indicada y le pasa los datos.
        return view('visitantes.formulario');
    }

    /**
     * Registra un nuevo visitante.
     *
     * @param  StoreVisitorRequest  $request  Petición ya validada.
     * @return \Illuminate\Http\RedirectResponse Redirección a `visitors.index` con mensaje flash.
     */
    public function store(StoreVisitorRequest $request)
    {
        // Los datos ya llegan validados por la FormRequest; el servicio los guarda.
        $this->visitorService->create($request->validated());

        // Redirige al listado y deja un mensaje flash que la plantilla muestra como aviso.
        return redirect()
            ->route('visitors.index')
            ->with('message', 'Visitante creado correctamente.');
    }

    /**
     * Muestra el detalle de un visitante.
     *
     * @param  int  $id
     * @return \Illuminate\View\View Vista `visitantes.detalle` con la variable `visitor`.
     */
    public function show(int $id)
    {
        // Busca el registro; si no existe responde 404 (findOrFail).
        $visitor = $this->visitorService->find($id);

        // Responde con la vista Blade indicada y le pasa los datos.
        return view('visitantes.detalle', compact('visitor'));
    }

    /**
     * Muestra el formulario de edición.
     *
     * @param  int  $id
     * @return \Illuminate\View\View Vista `visitantes.formulario` con la variable `visitor`.
     */
    public function edit(int $id)
    {
        // Busca el registro; si no existe responde 404 (findOrFail).
        $visitor = $this->visitorService->find($id);

        // Responde con la vista Blade indicada y le pasa los datos.
        return view('visitantes.formulario', compact('visitor'));
    }

    /**
     * Actualiza los datos de un visitante.
     *
     * @param  UpdateVisitorRequest  $request  Petición ya validada.
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse Redirección a `visitors.index` con mensaje flash.
     */
    public function update(UpdateVisitorRequest $request, int $id)
    {
        // Actualiza el registro con los datos ya validados.
        $this->visitorService->update($id, $request->validated());

        // Redirige al listado y deja un mensaje flash que la plantilla muestra como aviso.
        return redirect()
            ->route('visitors.index')
            ->with('message', 'Visitante actualizado correctamente.');
    }

    /**
     * Elimina un visitante.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse Redirección a `visitors.index` con mensaje flash.
     */
    public function destroy(int $id)
    {
        // Elimina el registro mediante el servicio.
        $this->visitorService->delete($id);

        // Redirige al listado y deja un mensaje flash que la plantilla muestra como aviso.
        return redirect()
            ->route('visitors.index')
            ->with('message', 'Visitante eliminado correctamente.');
    }
}
