{{-- Listado de visitantes (`visitors.index`). Recibe: $visitors (paginador). --}}
@use('App\Support\Format')

@php
    $columns = [
        ['label' => 'Nombre completo', 'icon' => 'user-round'],
        ['label' => 'Identificación', 'icon' => 'id-card'],
        ['label' => 'Teléfono', 'icon' => 'phone'],
        ['label' => 'Registro', 'icon' => 'calendar-days'],
        ['label' => 'Acciones', 'icon' => 'settings-2', 'align' => 'right'],
    ];
@endphp

<x-disenos.app title="Visitantes">
    <div class="space-y-6">
        {{-- Encabezado: título del módulo y botón para crear. --}}
        <x-interfaz.encabezado-pagina eyebrow="Directorio operativo" title="Visitantes" description="Catálogo de personas externas autorizadas para ingresar." icon="users" tone="sky">
            <x-interfaz.boton :href="route('visitors.create')" icon="user-plus">Nuevo visitante</x-interfaz.boton>
        </x-interfaz.encabezado-pagina>

        {{-- Tarjeta con el listado. --}}
        <x-interfaz.tarjeta class="overflow-hidden">
            <x-interfaz.tarjeta.encabezado title="Listado registrado" description="Ordenado del registro más reciente al más antiguo">
                <x-interfaz.insignia tone="sky">{{ $visitors->total() }} visitantes</x-interfaz.insignia>
            </x-interfaz.tarjeta.encabezado>

            {{-- Con registros: tabla y paginación. Sin registros: estado vacío con acción para crear. --}}
            @if ($visitors->isNotEmpty())
                <x-interfaz.tabla :$columns class="min-w-190">
                    @foreach ($visitors as $visitor)
                        <x-interfaz.tabla.fila>
                            <x-interfaz.tabla.celda>
                                <div class="flex items-center gap-3">
                                    <x-interfaz.avatar :name="$visitor->full_name" />
                                    <span class="font-semibold text-ink">{{ $visitor->full_name }}</span>
                                </div>
                            </x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda>
                                <span class="rounded-md bg-slate-100 px-2 py-1 font-mono text-xs font-medium text-slate-700">{{ $visitor->identification_number }}</span>
                            </x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda class="text-slate-700">
                                @if ($visitor->phone)
                                    {{ $visitor->phone }}
                                @else
                                    <x-interfaz.insignia>No registrado</x-interfaz.insignia>
                                @endif
                            </x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda class="text-slate-600">{{ Format::date($visitor->created_at) }}</x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda align="right">
                                <div class="flex justify-end gap-2">
                                    <x-interfaz.boton :href="route('visitors.show', $visitor->id)" variant="ghost" size="sm" icon="eye">Ver</x-interfaz.boton>
                                    <x-interfaz.boton :href="route('visitors.edit', $visitor->id)" variant="secondary" size="sm" icon="pencil">Editar</x-interfaz.boton>
                                    <x-interfaz.boton-eliminar :url="route('visitors.destroy', $visitor->id)" :name="$visitor->full_name" />
                                </div>
                            </x-interfaz.tabla.celda>
                        </x-interfaz.tabla.fila>
                    @endforeach
                </x-interfaz.tabla>
                <x-interfaz.paginacion :paginator="$visitors" noun="visitantes" />
            @else
                <x-interfaz.estado-vacio icon="users" title="Aún no hay visitantes registrados" description="Registra a la primera persona para poder crear visitas a su nombre.">
                    <x-interfaz.boton :href="route('visitors.create')" icon="user-plus">Crear visitante</x-interfaz.boton>
                </x-interfaz.estado-vacio>
            @endif
        </x-interfaz.tarjeta>
    </div>

    {{-- Confirmación antes de eliminar; la abren los botones "Eliminar" de la tabla. --}}
    <x-interfaz.dialogo-confirmacion>
        <x-slot:title>¿Eliminar a <span x-text="name"></span>?</x-slot:title>
        También se eliminarán todas sus visitas registradas. Esta acción no se puede deshacer.
    </x-interfaz.dialogo-confirmacion>
</x-disenos.app>
