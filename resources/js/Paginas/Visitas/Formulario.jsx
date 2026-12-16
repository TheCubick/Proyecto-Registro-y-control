/**
 * Alta y edición de visitas (`visits.create` / `visits.edit`).
 *
 * - Alta: Wizard guiado de 4 pasos (`Componentes/Visitas/AsistenteVisita`) → `POST /visitas`.
 * - Edición: formulario por secciones que incluye salida y estado → `PUT /visitas/{id}`.
 *
 * Las reglas de validación viven en `StoreVisitRequest` y `UpdateVisitRequest`.
 *
 * @param {Object} props
 * @param {Object} [props.visit] Visita a editar; si no existe, el formulario es de alta.
 * @param {Object[]} props.visitors Catálogo de visitantes para el selector.
 * @param {Object[]} props.departments Catálogo de departamentos para el selector.
 * @param {Object[]} props.users Usuarios que pueden figurar como responsables.
 */
import { Head, Link, useForm } from '@inertiajs/react';
import { Activity, Building2, ClipboardList, LogIn, LogOut, MessageSquareText, Ticket, UserCheck, UserPlus, Users } from 'lucide-react';
import CampoFormulario, { CampoSeleccion, CampoTexto } from '../../Componentes/Formularios/CampoFormulario';
import ContenedorFormulario, { AccionesFormulario, SeccionFormulario } from '../../Componentes/Formularios/ContenedorFormulario';
import AsistenteVisita from '../../Componentes/Visitas/AsistenteVisita';
import { VISIT_STATUSES } from '../../utilidades/estadoVisita';
import DisenoApp from '../../Disenos/DisenoApp';

/**
 * Adapta una fecha ISO al formato de `<input type="datetime-local">` (AAAA-MM-DDTHH:mm).
 *
 * @param {string|null} value
 * @returns {string}
 */
const dateValue = value => (value ? value.slice(0, 16) : '');

export default function Formulario({ visit, visitors, departments, users }) {
    // Con una visita existente se muestra el formulario de edición; sin ella, el asistente de 4 pasos.
    if (visit) {
        return <EditVisitForm visit={visit} visitors={visitors} departments={departments} users={users} />;
    }

    // Alta: el asistente por pasos reemplaza al formulario clásico.
    return (
        <DisenoApp>
            <Head title="Nueva visita" />
            <AsistenteVisita visitors={visitors} departments={departments} users={users} />
        </DisenoApp>
    );
}

/**
 * Formulario de edición por secciones (visitante, detalle, horario y estado).
 *
 * @param {Object} props Mismas props que la página.
 */
function EditVisitForm({ visit, visitors, departments, users }) {
    // Este formulario solo se abre con una visita existente, por lo que `editing` es verdadero.
    const editing = Boolean(visit);
    // Valores iniciales tomados de la visita; las fechas se recortan al formato de datetime-local.
    const form = useForm({
        visitor_id: visit?.visitor_id ?? '',
        department_id: visit?.department_id ?? '',
        user_id: visit?.user_id ?? '',
        reason: visit?.reason ?? '',
        badge_number: visit?.badge_number ?? '',
        entry_time: dateValue(visit?.entry_time),
        exit_time: dateValue(visit?.exit_time),
        status: visit?.status ?? 'dentro',
    });

    /** @param {import('react').FormEvent} event */
    const submit = event => {
        event.preventDefault();
        // PUT para actualizar la visita.
        editing ? form.put(`/visitas/${visit.id}`) : form.post('/visitas');
    };

    /**
     * Renderiza un selector ligado a un campo del formulario.
     *
     * @param {string} label Etiqueta visible.
     * @param {string} name Campo de `form.data`.
     * @param {Object[]} options Registros a listar.
     * @param {(item: Object) => string} text Texto de cada opción.
     * @param {import('react').ComponentType} icon Icono del campo.
     */
    const select = (label, name, options, text, icon) => (
        <CampoFormulario id={name} label={label} error={form.errors[name]}>
            <CampoSeleccion id={name} icon={icon} value={form.data[name]} onChange={e => form.setData(name, e.target.value)} error={form.errors[name]} required>
                <option value="">Selecciona una opción</option>
                {options.map(item => (
                    <option key={item.id} value={item.id}>
                        {text(item)}
                    </option>
                ))}
            </CampoSeleccion>
        </CampoFormulario>
    );

    // Renderizado: formulario en tres secciones (visitante y destino, detalle, horario y estado).
    return (
        <DisenoApp>
            <Head title={editing ? 'Editar visita' : 'Nueva visita'} />
            <ContenedorFormulario
                title={editing ? 'Editar visita' : 'Nueva visita'}
                subtitle="Completa los datos del registro de acceso."
                icon={ClipboardList}
                maxWidth="max-w-2xl"
                onSubmit={submit}
            >
                {/* Sección 1: visitante, departamento y usuario responsable. */}
                <SeccionFormulario step={1} title="Visitante y destino">
                    {select('Visitante', 'visitor_id', visitors, item => `${item.full_name} - ${item.identification_number}`, Users)}
                    {/* Enlace para registrar al visitante si no aparece (solo se muestra en altas). */}
                    {!editing && (
                        <p className="-mt-2 text-xs text-slate-500">
                            ¿La persona no aparece?{' '}
                            <Link href="/visitantes/crear" className="inline-flex items-center gap-1 font-semibold text-cobalt-600 hover:text-cobalt-700">
                                <UserPlus className="size-3.5" aria-hidden="true" />
                                Registrar visitante
                            </Link>
                        </p>
                    )}
                    {select('Departamento', 'department_id', departments, item => `${item.name} - ${item.building_floor}`, Building2)}
                    {select('Usuario responsable', 'user_id', users, item => `${item.name} - ${item.email}`, UserCheck)}
                </SeccionFormulario>

                {/* Sección 2: motivo y número de gafete. */}
                <SeccionFormulario step={2} title="Detalle de la visita">
                    <CampoFormulario id="reason" label="Motivo" error={form.errors.reason}>
                        <CampoTexto
                            id="reason"
                            icon={MessageSquareText}
                            value={form.data.reason}
                            onChange={e => form.setData('reason', e.target.value)}
                            error={form.errors.reason}
                            placeholder="Ej. Entrega de documentos"
                            required
                        />
                    </CampoFormulario>
                    <CampoFormulario id="badge_number" label="Número de gafete" error={form.errors.badge_number} optional>
                        <CampoTexto
                            id="badge_number"
                            icon={Ticket}
                            value={form.data.badge_number}
                            onChange={e => form.setData('badge_number', e.target.value)}
                            error={form.errors.badge_number}
                            placeholder="Ej. GAF-05"
                        />
                    </CampoFormulario>
                </SeccionFormulario>

                {/* Sección 3: horas de entrada y salida, y estado de la visita. */}
                <SeccionFormulario step={3} title="Horario y estado">
                    <div className="grid gap-4 sm:grid-cols-2">
                        <CampoFormulario id="entry_time" label="Entrada" error={form.errors.entry_time}>
                            <CampoTexto
                                id="entry_time"
                                type="datetime-local"
                                icon={LogIn}
                                value={form.data.entry_time}
                                onChange={e => form.setData('entry_time', e.target.value)}
                                error={form.errors.entry_time}
                                required
                            />
                        </CampoFormulario>
                        <CampoFormulario id="exit_time" label="Salida" error={form.errors.exit_time} optional>
                            <CampoTexto
                                id="exit_time"
                                type="datetime-local"
                                icon={LogOut}
                                value={form.data.exit_time}
                                onChange={e => form.setData('exit_time', e.target.value)}
                                error={form.errors.exit_time}
                            />
                        </CampoFormulario>
                    </div>
                    <CampoFormulario id="status" label="Estado" error={form.errors.status}>
                        <CampoSeleccion id="status" icon={Activity} value={form.data.status} onChange={e => form.setData('status', e.target.value)} error={form.errors.status} required>
                            {/* Opciones de estado tomadas del catálogo de estadoVisita.js. */}
                            {Object.entries(VISIT_STATUSES).map(([value, meta]) => (
                                <option key={value} value={value}>
                                    {meta.option}
                                </option>
                            ))}
                        </CampoSeleccion>
                    </CampoFormulario>
                </SeccionFormulario>

                {/* Botones Cancelar y Actualizar. */}
                <AccionesFormulario cancelHref="/visitas" processing={form.processing} editing={editing} />
            </ContenedorFormulario>
        </DisenoApp>
    );
}
