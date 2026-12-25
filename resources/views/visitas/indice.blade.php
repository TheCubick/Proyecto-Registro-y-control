{{--
    Bitácora de visitas (`visits.index`): indicadores y tabla con filas coloreadas por estado.
    Recibe: $visits (paginador; cada visita trae `visitor`, `department` y `user`).
--}}
@use('App\Enums\VisitStatus')
@use('App\Support\Format')

@php
    $columns = [
        ['label' => 'Visitante', 'icon' => 'user-round'],
        ['label' => 'Departamento', 'icon' => 'building-2'],
        ['label' => 'Motivo', 'icon' => 'message-square-text'],
        ['label' => 'Gafete', 'icon' => 'ticket'],
        ['label' => 'Entrada', 'icon' => 'log-in'],
        ['label' => 'Salida', 'icon' => 'log-out'],
        ['label' => 'Estado', 'icon' => 'activity'],
        ['label' => 'Acciones', 'icon' => 'settings-2', 'align' => 'right'],
    ];

    // Indicadores calculados solo con las filas de la página actual (no con el total de la base de datos).
    $inside = $visits->where('status', VisitStatus::Dentro->value);
    $finished = $visits->where('status', VisitStatus::Completado->value)->count();
    $withoutBadge = $inside->whereNull('badge_number')->count();
@endphp

<x-disenos.app title="Visitas">
    <div class="space-y-6">
        {{-- Encabezado: título del módulo y botón para crear. --}}
        <x-interfaz.encabezado-pagina eyebrow="Control de acceso" title="Visitas" description="Registra y consulta los ingresos al edificio." icon="clipboard-list">
            <x-interfaz.boton :href="route('visits.create')" icon="plus">Registrar visita</x-interfaz.boton>
        </x-interfaz.encabezado-pagina>

        {{-- Tarjetas de indicadores. --}}
        <div class="escalonado grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-interfaz.tarjeta-estadistica label="Visitas registradas" :value="$visits->total()" hint="Total histórico" icon="clipboard-list" />
            <x-interfaz.tarjeta-estadistica label="En edificio" :value="$inside->count()" hint="En la página actual" icon="door-open" tone="emerald" />
            <x-interfaz.tarjeta-estadistica label="Salidas registradas" :value="$finished" hint="En la página actual" icon="circle-check" tone="slate" />
            <x-interfaz.tarjeta-estadistica label="Dentro sin gafete" :value="$withoutBadge" hint="Requieren atención" icon="ticket-x" :tone="$withoutBadge ? 'amber' : 'slate'" />
        </div>

        {{-- Tarjeta con el listado y la leyenda de colores. --}}
        <x-interfaz.tarjeta class="overflow-hidden">
            <x-interfaz.tarjeta.encabezado title="Bitácora de visitas" description="Ordenada de la entrada más reciente a la más antigua">
                @foreach (VisitStatus::cases() as $status)
                    <x-interfaz.insignia :tone="$status->tone()" dot>{{ $status->label() }}</x-interfaz.insignia>
                @endforeach
            </x-interfaz.tarjeta.encabezado>

            {{-- Con registros: tabla y paginación. Sin registros: estado vacío con acción para crear. --}}
            @if ($visits->isNotEmpty())
                <x-interfaz.tabla :$columns class="min-w-260">
                    @foreach ($visits as $visit)
                        <x-interfaz.tabla.fila :tone="VisitStatus::from($visit->status)->tone()">
                            <x-interfaz.tabla.celda>
                                <div class="flex items-center gap-3">
                                    <x-interfaz.avatar :name="$visit->visitor->full_name" />
                                    <div class="min-w-0">
                                        <p class="font-semibold text-ink">{{ $visit->visitor->full_name }}</p>
                                        <p class="font-mono text-xs text-slate-500">{{ $visit->visitor->identification_number }}</p>
                                    </div>
                                </div>
                            </x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda class="font-medium text-slate-700">{{ $visit->department->name }}</x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda class="max-w-50 truncate text-slate-700" :title="$visit->reason">{{ $visit->reason }}</x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda>
                                {{-- Sin gafete se muestra una insignia ámbar de alerta. --}}
                                @if ($visit->badge_number)
                                    <x-interfaz.insignia tone="cobalt" icon="ticket" class="font-mono">{{ $visit->badge_number }}</x-interfaz.insignia>
                                @else
                                    <x-interfaz.insignia tone="amber" icon="ticket-x">No asignado</x-interfaz.insignia>
                                @endif
                            </x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda class="whitespace-nowrap text-slate-700">{{ Format::dateTime($visit->entry_time) }}</x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda class="whitespace-nowrap text-slate-700">{{ Format::dateTime($visit->exit_time) }}</x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda><x-interfaz.insignia-estado :status="$visit->status" /></x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda align="right">
                                <div class="flex justify-end gap-2">
                                    <x-interfaz.boton :href="route('visits.show', $visit->id)" variant="ghost" size="sm" icon="eye">Ver</x-interfaz.boton>
                                    <x-interfaz.boton :href="route('visits.edit', $visit->id)" variant="secondary" size="sm" icon="pencil">Editar</x-interfaz.boton>
                                    <x-interfaz.boton-eliminar :url="route('visits.destroy', $visit->id)" :name="$visit->visitor->full_name" />
                                </div>
                            </x-interfaz.tabla.celda>
                        </x-interfaz.tabla.fila>
                    @endforeach
                </x-interfaz.tabla>
                <x-interfaz.paginacion :paginator="$visits" noun="visitas" />
            @else
                <x-interfaz.estado-vacio icon="clipboard-list" title="Aún no hay visitas registradas" description="Cuando una persona ingrese al edificio, regístrala aquí para llevar el control de su estancia.">
                    <x-interfaz.boton :href="route('visits.create')" icon="plus">Registrar visita</x-interfaz.boton>
                </x-interfaz.estado-vacio>
            @endif
        </x-interfaz.tarjeta>
    </div>

    {{-- Confirmación antes de eliminar; la abren los botones "Eliminar" de la tabla. --}}
    <x-interfaz.dialogo-confirmacion title="¿Eliminar esta visita?">
        Se eliminará el registro de <strong class="font-semibold text-ink" x-text="name"></strong>. Si fue un error de captura,
        considera cambiar su estado a “Cancelado” para conservar el historial.
    </x-interfaz.dialogo-confirmacion>
</x-disenos.app>
