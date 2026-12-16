<?php

namespace App\Http\Controllers;

use App\Http\Requests\Visitors\StoreVisitorRequest;
use App\Http\Requests\Visitors\UpdateVisitorRequest;
use App\service\visitors\VisitorService;
use Inertia\Inertia;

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
     * Lista los visitantes, 10 por página.
     *
     * @return \Inertia\Response Página React `Visitantes/Indice` con la prop `visitors`.
     */
    public function index()
    {
        // Consulta paginada (10 por página) a través del servicio.
        $visitors = $this->visitorService->getAll();

        // Responde con la página React indicada y le pasa los datos como props.
        return Inertia::render('Visitantes/Indice', compact('visitors'));
    }

    /**
     * Muestra el formulario de alta.
     *
     * @return \Inertia\Response Página React `Visitantes/Formulario`.
     */
    public function create()
    {
        // Responde con la página React indicada y le pasa los datos como props.
        return Inertia::render('Visitantes/Formulario');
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

        // Redirige al listado y deja un mensaje flash que React muestra como aviso.
        return redirect()
            ->route('visitors.index')
            ->with('message', 'Visitante creado correctamente.');
    }

    /**
     * Muestra el detalle de un visitante.
     *
     * @param  int  $id
     * @return \Inertia\Response Página React `Visitantes/Detalle` con la prop `visitor`.
     */
    public function show(int $id)
    {
        // Busca el registro; si no existe responde 404 (findOrFail).
        $visitor = $this->visitorService->find($id);

        // Responde con la página React indicada y le pasa los datos como props.
        return Inertia::render('Visitantes/Detalle', compact('visitor'));
    }

    /**
     * Muestra el formulario de edición.
     *
     * @param  int  $id
     * @return \Inertia\Response Página React `Visitantes/Formulario` con la prop `visitor`.
     */
    public function edit(int $id)
    {
        // Busca el registro; si no existe responde 404 (findOrFail).
        $visitor = $this->visitorService->find($id);

        // Responde con la página React indicada y le pasa los datos como props.
        return Inertia::render('Visitantes/Formulario', compact('visitor'));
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

        // Redirige al listado y deja un mensaje flash que React muestra como aviso.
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

        // Redirige al listado y deja un mensaje flash que React muestra como aviso.
        return redirect()
            ->route('visitors.index')
            ->with('message', 'Visitante eliminado correctamente.');
    }
}
