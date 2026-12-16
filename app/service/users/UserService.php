<?php

namespace App\service\users;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Capa de servicio del módulo de usuarios.
 *
 * Encapsula el acceso a datos del modelo `User` para que el controlador
 * solo coordine la petición. Se inyecta en `UserController` por constructor.
 */
class UserService
{
    /**
     * Lista los usuarios paginados.
     *
     * @param  int  $perPage  Registros por página.
     * @return LengthAwarePaginator
     */
    public function paginate(int $perPage = 32): LengthAwarePaginator
    {
        // Más recientes primero; 32 por página como en los demás módulos.
        return User::latest()->paginate($perPage);
    }

    /**
     * Crea un usuario.
     *
     * @param  array<string, mixed>  $data  Datos validados.
     * @return User El usuario creado.
     */
    public function create(array $data): User
    {
        // Mass assignment: solo se guardan los campos de #[Fillable] del modelo.
        return User::create($data);
    }

    /**
     * Busca un usuario por su identificador.
     *
     * @param  int  $id
     * @return User
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException Si no existe (se traduce en HTTP 404).
     */
    public function find(int $id): User
    {
        // findOrFail lanza 404 si no existe.
        return User::findOrFail($id);
    }

    /**
     * Actualiza un usuario.
     *
     * @param  int  $id
     * @param  array<string, mixed>  $data  Datos validados.
     * @return bool true si se actualizó el registro.
     */
    public function update(int $id, array $data): bool
    {
        // Se carga el modelo y se usa update() para respetar casts (p. ej. `password` hashed).
        return $this->find($id)->update($data);
    }

    /**
     * Elimina un usuario.
     *
     * @param  int  $id
     * @return bool true si se eliminó el registro.
     */
    public function delete(int $id): bool
    {
        // OJO: visits.user_id tiene ON DELETE CASCADE (B6), borrar un usuario borra sus visitas.
        return $this->find($id)->delete();
    }
}
