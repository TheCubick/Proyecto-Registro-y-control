<?php

namespace App\Http\Requests\Departments;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Valida los datos para el alta de un departamento.
 *
 * Laravel ejecuta esta clase antes de entrar al controlador: si la validación
 * falla, redirige de vuelta con los errores, que Inertia expone en `form.errors`.
 * Regla de negocio: El nombre debe ser único en la tabla `departments`.
 */
class StoreDepartmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Sin autenticación por ahora: todos pueden enviar el formulario (pendiente RBAC).
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Reglas por campo; si alguna falla, Laravel redirige con los errores a `form.errors`.
        return [
            'name' => 'required|string|max:255|unique:departments,name',
            'building_floor' => 'required|string|max:255',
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
