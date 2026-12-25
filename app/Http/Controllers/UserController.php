<?php

namespace App\Http\Controllers;

use App\service\users\UserService;
use Illuminate\Http\Request;

/**
 * Controlador del módulo de usuarios (rutas `users.*`).
 *
 * Recibe las peticiones y delega la persistencia a UserService; responde con
 * vistas Blade o redirecciones con mensaje flash.
 * Pendiente: FormRequests (`app/Http/Requests/Users`) y RBAC. Ver docs/backend_rutas.md (§5–6).
 */
class UserController extends Controller
{
    private UserService $userService;

    /**
     * @param  UserService  $userService  Servicio inyectado por el contenedor de Laravel.
     */
    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    /**
     * Lista los usuarios, 32 por página.
     *
     * @return \Illuminate\View\View Vista `usuarios.indice` con la variable `users`.
     */
    public function index()
    {
        // El servicio devuelve la consulta paginada.
        $users = $this->userService->paginate(32);
        // Responde con la vista Blade indicada y le pasa los datos.
        return view('usuarios.indice', compact('users'));
    }

    /**
     * Muestra el formulario de alta.
     *
     * @return \Illuminate\View\View Vista `usuarios.formulario`.
     */
    public function create()
    {
        return view('usuarios.formulario');
    }

    /**
     * Guarda un nuevo usuario.
     *
     * @param  Request  $request  Pendiente: cambiar por un StoreUserRequest con validación.
     * @return \Illuminate\Http\RedirectResponse Redirección a `users.index` con mensaje flash.
     */
    public function store(Request $request)
    {
        // TODO: validar con una FormRequest; mientras tanto solo se toman los campos esperados.
        $this->userService->create($request->only(['name', 'email', 'password']));

        return redirect()->route('users.index')->with('message', 'Usuario creado correctamente.');
    }

    /**
     * Muestra la ficha de un usuario.
     *
     * @param  int  $id
     * @return \Illuminate\View\View Vista `usuarios.detalle` con la variable `user`.
     */
    public function show(int $id)
    {
        $user = $this->userService->find($id);
        return view('usuarios.detalle', compact('user'));
    }

    /**
     * Muestra el formulario de edición.
     *
     * @param  int  $id
     * @return \Illuminate\View\View Vista `usuarios.formulario` con la variable `user`.
     */
    public function edit(int $id)
    {
        $user = $this->userService->find($id);
        return view('usuarios.formulario', compact('user'));
    }

    /**
     * Actualiza un usuario.
     *
     * @param  Request  $request  Pendiente: cambiar por un UpdateUserRequest con validación.
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse Redirección a `users.index` con mensaje flash.
     */
    public function update(Request $request, int $id)
    {
        // TODO: validar con una FormRequest; mientras tanto solo se toman los campos esperados.
        $data = $request->only(['name', 'email', 'password']);

        // Contraseña vacía significa "no cambiarla": se quita para no guardar un null.
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $this->userService->update($id, $data);

        return redirect()->route('users.index')->with('message', 'Usuario actualizado exitosamente.');
    }

    /**
     * Elimina un usuario.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse Redirección a `users.index` con mensaje flash.
     */
    public function destroy(int $id)
    {
        // Elimina el registro mediante el servicio (sus visitas caen en cascada, B6).
        $this->userService->delete($id);

        return redirect()->route('users.index')->with('message', 'Usuario eliminado exitosamente.');
    }
}
