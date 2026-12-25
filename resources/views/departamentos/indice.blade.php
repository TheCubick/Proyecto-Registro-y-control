{{-- Listado de departamentos (`departments.index`). Recibe: $departments (paginador). --}}
@use('App\Support\Format')

@php
    $columns = [
        ['label' => 'Departamento', 'icon' => 'building-2'],
        ['label' => 'Edificio / Piso', 'icon' => 'map-pin'],
        ['label' => 'Alta', 'icon' => 'calendar-days'],
        ['label' => 'Acciones', 'icon' => 'settings-2', 'align' => 'right'],
    ];
@endphp

<x-disenos.app title="Departamentos">
    <div class="space-y-6">
        {{-- Encabezado: título del módulo y botón para crear. --}}
        <x-interfaz.encabezado-pagina eyebrow="Directorio operativo" title="Departamentos" description="Administra las áreas del edificio y su ubicación." icon="building-2" tone="violet">
            <x-interfaz.boton :href="route('departments.create')" icon="plus">Nuevo departamento</x-interfaz.boton>
        </x-interfaz.encabezado-pagina>

        {{-- Tarjeta con el listado. --}}
        <x-interfaz.tarjeta class="overflow-hidden">
            <x-interfaz.tarjeta.encabezado title="Listado registrado" description="Áreas disponibles como destino de las visitas">
                <x-interfaz.insignia tone="violet">{{ $departments->total() }} departamentos</x-interfaz.insignia>
            </x-interfaz.tarjeta.encabezado>

            {{-- Con registros: tabla y paginación. Sin registros: estado vacío con acción para crear. --}}
            @if ($departments->isNotEmpty())
                <x-interfaz.tabla :$columns class="min-w-160">
                    @foreach ($departments as $department)
                        <x-interfaz.tabla.fila>
                            <x-interfaz.tabla.celda>
                                <div class="flex items-center gap-3">
                                    <x-interfaz.icono-cuadro icon="building-2" tone="violet" size="sm" />
                                    <span class="font-semibold text-ink">{{ $department->name }}</span>
                                </div>
                            </x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda class="text-slate-700">{{ $department->building_floor }}</x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda class="text-slate-600">{{ Format::date($department->created_at) }}</x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda align="right">
                                <div class="flex justify-end gap-2">
                                    <x-interfaz.boton :href="route('departments.edit', $department->id)" variant="secondary" size="sm" icon="pencil">Editar</x-interfaz.boton>
                                    <x-interfaz.boton-eliminar :url="route('departments.destroy', $department->id)" :name="$department->name" />
                                </div>
                            </x-interfaz.tabla.celda>
                        </x-interfaz.tabla.fila>
                    @endforeach
                </x-interfaz.tabla>
                <x-interfaz.paginacion :paginator="$departments" noun="departamentos" />
            @else
                <x-interfaz.estado-vacio icon="building-2" title="Aún no hay departamentos registrados" description="Registra las áreas del edificio para poder asignarlas como destino de las visitas.">
                    <x-interfaz.boton :href="route('departments.create')" icon="plus">Crear departamento</x-interfaz.boton>
                </x-interfaz.estado-vacio>
            @endif
        </x-interfaz.tarjeta>
    </div>

    {{-- Confirmación antes de eliminar; la abren los botones "Eliminar" de la tabla. --}}
    <x-interfaz.dialogo-confirmacion>
        <x-slot:title>¿Eliminar "<span x-text="name"></span>"?</x-slot:title>
        También se eliminarán todas las visitas registradas a este departamento. Esta acción no se puede deshacer.
    </x-interfaz.dialogo-confirmacion>
</x-disenos.app>
