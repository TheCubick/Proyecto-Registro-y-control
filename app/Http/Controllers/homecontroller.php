<?php

namespace App\Http\Controllers;


/**
 * Controlador de acción única para la página de inicio (ruta `/`).
 */
class homecontroller extends Controller
{
    //Invoke solo sirve cuando no tenemos más 'ramas' a quien llamar
    /**
     * Muestra el panel principal.
     *
     * @return \Illuminate\View\View Vista `inicio.indice`.
     */
    public function __invoke()
    {
        // Solo renderiza la vista de inicio; no consulta datos.
        return view('inicio.indice');
    }
}
