{{-- Ficha de una visita (`visits.show`). Recibe: $visit con `visitor`, `department` y `user`. --}}
@use('App\Enums\VisitStatus')
@use('App\Support\Format')

@php
    // Visita en curso: estado «dentro» y sin hora de salida.
    $inside = $visit->status === VisitStatus::Dentro->value && ! $visit->exit_time;
    // Si la visita sigue dentro, la duración se calcula hasta el momento actual.
    $duration = Format::duration($visit->entry_time, $visit->exit_time);
@endphp

<x-disenos.app title="Detalle de visita">
    <div class="mx-auto max-w-4xl space-y-6">
        <x-interfaz.boton :href="route('visits.index')" variant="ghost" size="sm" icon="arrow-left">Volver a visitas</x-interfaz.boton>

        {{-- Encabezado: visitante, estado y botón Editar. --}}
        <x-interfaz.tarjeta class="p-6">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4">
                    <x-interfaz.avatar :name="$visit->visitor->full_name" size="lg" />
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-cobalt-600">Visita #{{ $visit->id }}</p>
                        <h1 class="text-2xl font-bold tracking-tight text-ink">{{ $visit->visitor->full_name }}</h1>
                        <div class="mt-2">
                            <x-interfaz.insignia-estado :status="$visit->status" />
                        </div>
                    </div>
                </div>
                <x-interfaz.boton :href="route('visits.edit', $visit->id)" icon="pencil">Editar</x-interfaz.boton>
            </div>
        </x-interfaz.tarjeta>

        <div class="grid gap-6 lg:grid-cols-5">
            {{-- Datos del registro: visitante, destino, gafete, responsable y motivo. --}}
            <x-interfaz.tarjeta class="lg:col-span-3">
                <x-interfaz.tarjeta.encabezado title="Datos del registro" icon="message-square-text" />
                <dl class="grid gap-6 p-6 sm:grid-cols-2">
                    <x-interfaz.dato-detalle icon="id-card" label="Identificación"><span class="font-mono">{{ $visit->visitor->identification_number }}</span></x-interfaz.dato-detalle>
                    <x-interfaz.dato-detalle icon="building-2" label="Departamento">{{ $visit->department->name }}</x-interfaz.dato-detalle>
                    <x-interfaz.dato-detalle icon="map-pin" label="Ubicación">{{ $visit->department->building_floor }}</x-interfaz.dato-detalle>
                    <x-interfaz.dato-detalle icon="ticket" label="Gafete">
                        @if ($visit->badge_number)
                            <span class="font-mono">{{ $visit->badge_number }}</span>
                        @else
                            <x-interfaz.insignia tone="amber">No asignado</x-interfaz.insignia>
                        @endif
                    </x-interfaz.dato-detalle>
                    <x-interfaz.dato-detalle icon="user-check" label="Usuario responsable">{{ $visit->user->name }}</x-interfaz.dato-detalle>
                    <x-interfaz.dato-detalle icon="user-round" label="Motivo">{{ $visit->reason }}</x-interfaz.dato-detalle>
                </dl>
            </x-interfaz.tarjeta>

            {{-- Línea de tiempo: entrada, salida y duración. --}}
            <x-interfaz.tarjeta class="lg:col-span-2">
                <x-interfaz.tarjeta.encabezado title="Tiempos de estancia" icon="hourglass" tone="emerald" />
                <ol class="relative space-y-6 p-6">
                    <span class="absolute bottom-12 left-9.75 top-12 w-px bg-slate-200" aria-hidden="true"></span>
                    <li class="relative flex gap-3">
                        <span class="z-10 inline-flex size-8 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-4 ring-surface">
                            <x-interfaz.icono name="log-in" class="size-4" />
                        </span>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-[0.06em] text-slate-400">Entrada</p>
                            <p class="mt-0.5 text-sm font-semibold text-ink">{{ Format::dateTime($visit->entry_time) }}</p>
                        </div>
                    </li>
                    <li class="relative flex gap-3">
                        <span @class(['z-10 inline-flex size-8 items-center justify-center rounded-full ring-4 ring-surface', 'bg-slate-100 text-slate-600' => $visit->exit_time, 'bg-amber-50 text-amber-600' => ! $visit->exit_time])>
                            <x-interfaz.icono name="log-out" class="size-4" />
                        </span>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-[0.06em] text-slate-400">Salida</p>
                            <p class="mt-0.5 text-sm font-semibold text-ink">{{ Format::dateTime($visit->exit_time, 'Sin salida registrada') }}</p>
                        </div>
                    </li>
                </ol>
                {{-- La duración solo se muestra si las fechas son válidas. --}}
                @if ($duration)
                    <div class="mx-6 mb-6 rounded-xl bg-slate-50 px-4 py-3 text-sm ring-1 ring-inset ring-slate-200">
                        <span class="text-slate-500">{{ $inside ? 'Tiempo en el edificio:' : 'Duración de la visita:' }}</span>
                        <span class="font-semibold text-ink">{{ $duration }}</span>
                    </div>
                @endif
            </x-interfaz.tarjeta>
        </div>
    </div>
</x-disenos.app>
