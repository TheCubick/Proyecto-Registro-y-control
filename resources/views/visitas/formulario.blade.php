{{--
    Alta y edición de visitas (`visits.create` / `visits.edit`).
    - Alta: asistente de 4 pasos (`components/visitas/asistente`) → POST, valida StoreVisitRequest.
    - Edición: formulario por secciones con salida y estado → PUT, valida UpdateVisitRequest.
    Recibe: $visitors, $departments, $users y, solo en edición, $visit.
--}}
@use('App\Enums\VisitStatus')

@isset($visit)
    @php
        // Formato que exige <input type="datetime-local">.
        $inputFormat = 'Y-m-d\TH:i';
    @endphp

    <x-disenos.app title="Editar visita">
        <x-formularios.contenedor
            title="Editar visita"
            subtitle="Completa los datos del registro de acceso."
            icon="clipboard-list"
            max-width="max-w-2xl"
            :action="route('visits.update', $visit->id)"
            method="PUT"
        >
            {{-- Sección 1: visitante, departamento y usuario responsable. --}}
            <x-formularios.seccion :step="1" title="Visitante y destino">
                <x-formularios.campo-seleccion
                    name="visitor_id" label="Visitante" icon="users" placeholder="Selecciona una opción" required
                    :value="$visit->visitor_id"
                    :options="$visitors->mapWithKeys(fn ($item) => [$item->id => $item->full_name.' - '.$item->identification_number])"
                />
                <x-formularios.campo-seleccion
                    name="department_id" label="Departamento" icon="building-2" placeholder="Selecciona una opción" required
                    :value="$visit->department_id"
                    :options="$departments->mapWithKeys(fn ($item) => [$item->id => $item->name.' - '.$item->building_floor])"
                />
                <x-formularios.campo-seleccion
                    name="user_id" label="Usuario responsable" icon="user-check" placeholder="Selecciona una opción" required
                    :value="$visit->user_id"
                    :options="$users->mapWithKeys(fn ($item) => [$item->id => $item->name.' - '.$item->email])"
                />
            </x-formularios.seccion>

            {{-- Sección 2: motivo y número de gafete. --}}
            <x-formularios.seccion :step="2" title="Detalle de la visita">
                <x-formularios.campo-texto name="reason" label="Motivo" icon="message-square-text" :value="$visit->reason" placeholder="Ej. Entrega de documentos" required />
                <x-formularios.campo-texto name="badge_number" label="Número de gafete" icon="ticket" :value="$visit->badge_number" placeholder="Ej. GAF-05" optional />
            </x-formularios.seccion>

            {{-- Sección 3: horas de entrada y salida, y estado de la visita. --}}
            <x-formularios.seccion :step="3" title="Horario y estado">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-formularios.campo-texto name="entry_time" type="datetime-local" label="Entrada" icon="log-in" :value="$visit->entry_time->format($inputFormat)" required />
                    <x-formularios.campo-texto name="exit_time" type="datetime-local" label="Salida" icon="log-out" :value="$visit->exit_time?->format($inputFormat)" optional />
                </div>
                <x-formularios.campo-seleccion name="status" label="Estado" icon="activity" :value="$visit->status" :options="VisitStatus::options()" required />
            </x-formularios.seccion>

            <x-formularios.acciones :cancel-href="route('visits.index')" editing />
        </x-formularios.contenedor>
    </x-disenos.app>
@else
    <x-disenos.app title="Nueva visita">
        <x-visitas.asistente :$visitors :$departments :$users />
    </x-disenos.app>
@endisset
