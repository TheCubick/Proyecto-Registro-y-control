<?php

namespace App\Http\Requests\Departments;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Valida los datos para la edición de un departamento.
 *
 * Laravel ejecuta esta clase antes de entrar al controlador: si la validación
 * falla, redirige de vuelta con los errores, que Inertia expone en `form.errors`.
 * Regla de negocio: El nombre debe ser único, ignorando el propio registro que se edita.
 */
class UpdateDepartmentRequest extends FormRequest
{
    /**
     * Determina si el usuario puede realizar esta petición.
     *
     * Actualmente permite a todos; aquí se aplicará la autorización por rol (RBAC).
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // Sin autenticación por ahora: todos pueden enviar el formulario (pendiente RBAC).
        return true;
    }

    /**
     * Reglas de validación de los campos.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Reglas por campo; si alguna falla, Laravel redirige con los errores a `form.errors`.
        return [
            // Nombre del departamento: obligatorio y único.
            'name' => [
                'required',
                'string',
                'max:255',
                // Nombre único; en edición se ignora el propio registro (ID de la ruta).
                Rule::unique('departments', 'name')->ignore($this->route('id')),
            ],
            // Edificio o piso donde está el departamento.
            'building_floor' => [
                'required',
                'string',
                'max:255',
            ],
        ];
    }

    /**
     * Mensajes de error personalizados en español.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        // Texto que ve el usuario cuando falla una regla concreta (campo.regla => mensaje).
        return [
            'name.unique' => 'Este departamento ya existe.',
        ];
    }
}
