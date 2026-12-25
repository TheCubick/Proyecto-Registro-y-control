{{--
    Asistente de alta de visitas en 4 pasos. Es un <form> normal que envía a `visits.store`;
    Alpine muestra un paso a la vez (resources/js/componentes/asistenteVisita.js).
    - visitors, departments, users: catálogos para los selectores.
--}}
@props(['visitors', 'departments', 'users'])

@php
    use App\Support\Format;

    // Valores iniciales: lo enviado antes del error o campos vacíos; la entrada inicia con la hora actual.
    $form = [
        'visitor_id' => old('visitor_id', ''),
        'department_id' => old('department_id', ''),
        'user_id' => old('user_id', ''),
        'reason' => old('reason', ''),
        'badge_number' => old('badge_number', ''),
        'entry_time' => old('entry_time', now()->format('Y-m-d\TH:i')),
    ];

    // Primer mensaje de error de cada campo.
    $fieldErrors = collect($errors->getMessages())->map(fn (array $messages): string => $messages[0]);

    // Clase de animación según la dirección en que se avanza.
    $slide = "direction > 0 ? 'animate-paso-adelante' : direction < 0 ? 'animate-paso-atras' : ''";
@endphp

<x-formularios.panel title="Registrar visita" subtitle="Completa el registro en cuatro pasos." icon="clipboard-list" max-width="max-w-2xl">
    <div x-data="asistenteVisita({ form: {{ Js::from($form) }}, errors: {{ Js::from($fieldErrors) }} })" x-on:pageshow.window="processing = false">
        {{-- Indicador de progreso (pasos completados, activo y con error). --}}
        <x-formularios.indicador-pasos :steps="['Visitante', 'Destino', 'Gafete', 'Confirmación']" />

        {{-- `novalidate`: los campos vacíos los comprueba el propio asistente en lugar del navegador. --}}
        <form method="POST" action="{{ route('visits.store') }}" novalidate x-on:submit="submit($event)" class="p-6 pt-4 sm:p-8 sm:pt-4">
            @csrf
            <input type="hidden" name="status" value="dentro">

            <div class="relative min-h-[260px] overflow-hidden px-1 py-1">
                {{-- Paso 1: elegir al visitante del catálogo (o ir a registrarlo). --}}
                <div x-show="step === 0" @if ($errors->any()) x-cloak @endif x-bind:class="{{ $slide }}" class="space-y-5">
                    <x-visitas.titulo-paso title="¿Quién nos visita?" text="Selecciona a la persona registrada en el catálogo de visitantes." />
                    {{-- Los `data-*` de cada opción alimentan el resumen del último paso. --}}
                    <x-formularios.campo-seleccion reactive name="visitor_id" label="Visitante" icon="users" placeholder="Selecciona una opción">
                        @foreach ($visitors as $visitor)
                            <option value="{{ $visitor->id }}" data-name="{{ $visitor->full_name }}" data-identification="{{ $visitor->identification_number }}" data-initials="{{ Format::initials($visitor->full_name) }}">
                                {{ $visitor->full_name }} - {{ $visitor->identification_number }}
                            </option>
                        @endforeach
                    </x-formularios.campo-seleccion>
                    <div class="flex items-center gap-3 rounded-xl border border-dashed border-slate-300 bg-slate-50/70 px-4 py-3 text-sm text-slate-600">
                        <x-interfaz.icono name="user-plus" class="size-4 shrink-0 text-cobalt-600" />
                        <span>
                            ¿La persona no aparece?
                            <a href="{{ route('visitors.create') }}" class="font-semibold text-cobalt-600 hover:text-cobalt-700 hover:underline">Registrar visitante</a>
                        </span>
                    </div>
                </div>

                {{-- Paso 2: departamento destino, motivo y usuario responsable. --}}
                <div x-show="step === 1" x-cloak x-bind:class="{{ $slide }}" class="space-y-5">
                    <x-visitas.titulo-paso title="¿A dónde se dirige?" text="Indica el área destino, el motivo y quién registra el acceso." />
                    <x-formularios.campo-seleccion reactive name="department_id" label="Departamento" icon="building-2" placeholder="Selecciona una opción">
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" data-name="{{ $department->name }} · {{ $department->building_floor }}">{{ $department->name }} - {{ $department->building_floor }}</option>
                        @endforeach
                    </x-formularios.campo-seleccion>
                    <x-formularios.campo-texto reactive name="reason" label="Motivo de la visita" icon="message-square-text" placeholder="Ej. Entrega de documentos" />
                    <x-formularios.campo-seleccion reactive name="user_id" label="Usuario responsable" icon="user-check" placeholder="Selecciona una opción">
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" data-name="{{ $user->name }}">{{ $user->name }} - {{ $user->email }}</option>
                        @endforeach
                    </x-formularios.campo-seleccion>
                </div>

                {{-- Paso 3: número de gafete (opcional) y hora de entrada. --}}
                <div x-show="step === 2" x-cloak x-bind:class="{{ $slide }}" class="space-y-5">
                    <x-visitas.titulo-paso title="Gafete y hora de entrada" text="Registra el gafete entregado. La hora de entrada se llenó con la hora actual." />
                    <x-formularios.campo-texto reactive optional name="badge_number" label="Número de gafete" icon="ticket" placeholder="Ej. GAF-05" hint="Si no se entrega gafete, la visita aparecerá con una alerta ámbar." />
                    <x-formularios.campo-texto reactive type="datetime-local" name="entry_time" label="Entrada" icon="log-in" />
                </div>

                {{-- Paso 4: resumen para confirmar antes de registrar. --}}
                <div x-show="step === 3" x-cloak x-bind:class="{{ $slide }}" class="space-y-5">
                    <x-visitas.titulo-paso title="Confirma el registro" text="Revisa los datos antes de registrar la entrada." />
                    <div class="overflow-hidden rounded-2xl border border-slate-200">
                        <div class="flex items-center gap-3 bg-linear-to-r from-cobalt-50 to-surface px-5 py-4">
                            <x-interfaz.avatar name="" x-text="selected('visitor_id').initials" />
                            <div class="min-w-0">
                                <p class="font-bold text-ink" x-text="selected('visitor_id').name"></p>
                                <p class="font-mono text-xs text-slate-500" x-text="selected('visitor_id').identification"></p>
                            </div>
                            <x-interfaz.insignia tone="emerald" dot pulse class="ml-auto">Entrará al edificio</x-interfaz.insignia>
                        </div>
                        <dl class="grid gap-x-6 gap-y-4 border-t border-slate-100 px-5 py-4 text-sm sm:grid-cols-2">
                            <x-visitas.dato-resumen icon="building-2" label="Departamento"><span x-text="selected('department_id').name"></span></x-visitas.dato-resumen>
                            <x-visitas.dato-resumen icon="message-square-text" label="Motivo"><span x-text="form.reason"></span></x-visitas.dato-resumen>
                            <x-visitas.dato-resumen icon="user-check" label="Responsable"><span x-text="selected('user_id').name"></span></x-visitas.dato-resumen>
                            <x-visitas.dato-resumen icon="ticket" label="Gafete">
                                <span x-show="form.badge_number" x-text="form.badge_number" class="font-mono"></span>
                                <x-interfaz.insignia tone="amber" x-show="!form.badge_number">No asignado</x-interfaz.insignia>
                            </x-visitas.dato-resumen>
                            <x-visitas.dato-resumen icon="calendar-clock" label="Entrada"><span x-text="entryTime"></span></x-visitas.dato-resumen>
                        </dl>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:items-center sm:justify-between">
                {{-- Botón izquierdo: «Cancelar» en el primer paso, «Anterior» en los demás. --}}
                <x-interfaz.boton :href="route('visits.index')" variant="secondary" icon="x" x-show="step === 0">Cancelar</x-interfaz.boton>
                <x-interfaz.boton variant="secondary" icon="arrow-left" x-show="step > 0" x-cloak x-on:click="back()" x-bind:disabled="processing">Anterior</x-interfaz.boton>

                <span class="hidden text-xs font-medium text-slate-500 sm:block">Paso <span x-text="step + 1">1</span> de 4</span>

                {{-- Botón derecho: «Siguiente» en los primeros pasos y «Registrar visita» en el último. --}}
                <x-interfaz.boton type="submit" icon-right="arrow-right" x-show="!isLast">Siguiente</x-interfaz.boton>
                <x-formularios.boton-enviar icon="check" processing-text="Registrando..." x-show="isLast" x-cloak>Registrar visita</x-formularios.boton-enviar>
            </div>
        </form>
    </div>
</x-formularios.panel>
