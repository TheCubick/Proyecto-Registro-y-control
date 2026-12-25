{{--
    Alta y edición de departamentos (`departments.create` / `departments.edit`).
    Recibe: $department (solo en edición). Valida StoreDepartmentRequest / UpdateDepartmentRequest.
--}}
@php
    // Si llega un registro el formulario edita (PUT); si no, crea uno nuevo (POST).
    $department ??= null;
    $title = $department ? 'Editar departamento' : 'Nuevo departamento';
@endphp

<x-disenos.app :$title>
    <x-formularios.contenedor
        :$title
        subtitle="Completa los datos básicos del área."
        icon="building-2"
        :action="$department ? route('departments.update', $department->id) : route('departments.store')"
        :method="$department ? 'PUT' : 'POST'"
    >
        <x-formularios.campo-texto name="name" label="Nombre del departamento" icon="building-2" :value="$department?->name" placeholder="Ej. Recursos Humanos" required />
        <x-formularios.campo-texto name="building_floor" label="Edificio / Piso" icon="map-pin" :value="$department?->building_floor" placeholder="Ej. Planta baja" required />

        <x-formularios.acciones :cancel-href="route('departments.index')" :editing="(bool) $department" />
    </x-formularios.contenedor>
</x-disenos.app>
