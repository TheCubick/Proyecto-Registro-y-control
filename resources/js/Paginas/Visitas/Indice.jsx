/**
 * Listado de visitas (`visits.index`).
 *
 * Muestra indicadores de la página actual (personas dentro, salidas, gafetes
 * pendientes) y la bitácora con filas coloreadas según el estado de la visita.
 *
 * @param {Object} props
 * @param {Object} props.visits Paginador de Laravel; cada visita incluye `visitor`, `department` y `user`.
 */
import { Head, useForm } from '@inertiajs/react';
import { Activity, Building2, CircleCheck, ClipboardList, DoorOpen, Eye, LogIn, LogOut, MessageSquareText, Pencil, Plus, Settings2, Ticket, TicketX, Trash2, UserRound } from 'lucide-react';
import { useState } from 'react';
import Avatar from '../../Componentes/Interfaz/Avatar';
import Insignia, { InsigniaEstado } from '../../Componentes/Interfaz/Insignia';
import Boton, { EnlaceBoton } from '../../Componentes/Interfaz/Boton';
import Tarjeta, { EncabezadoTarjeta } from '../../Componentes/Interfaz/Tarjeta';
import EstadoVacio from '../../Componentes/Interfaz/EstadoVacio';
import { DialogoConfirmacion } from '../../Componentes/Interfaz/Modal';
import EncabezadoPagina from '../../Componentes/Interfaz/EncabezadoPagina';
import Paginacion from '../../Componentes/Interfaz/Paginacion';
import TarjetaEstadistica from '../../Componentes/Interfaz/TarjetaEstadistica';
import Tabla, { CuerpoTabla, EncabezadoTabla, FilaTabla, Celda } from '../../Componentes/Interfaz/Tabla';
import { formatDateTime } from '../../utilidades/formato';
import { visitStatus } from '../../utilidades/estadoVisita';
import DisenoApp from '../../Disenos/DisenoApp';

const COLUMNS = [
    { label: 'Visitante', icon: UserRound },
    { label: 'Departamento', icon: Building2 },
    { label: 'Motivo', icon: MessageSquareText },
    { label: 'Gafete', icon: Ticket },
    { label: 'Entrada', icon: LogIn },
    { label: 'Salida', icon: LogOut },
    { label: 'Estado', icon: Activity },
    { label: 'Acciones', icon: Settings2, align: 'right' },
];

export default function Indice({ visits }) {
    // Formulario sin campos: solo se usa su método `delete` y su estado `processing` para eliminar registros.
    const { delete: destroy, processing } = useForm();
    // Registro seleccionado para eliminar; mientras no sea null se muestra el diálogo de confirmación.
    const [toDelete, setToDelete] = useState(null);
    // El controlador envía un paginador (con `.data`); si llegara un arreglo simple se usa tal cual.
    const rows = visits.data ?? visits;

    // Indicadores calculados solo con las filas de la página actual (no con el total de la base de datos).
    const inside = rows.filter(visit => visit.status === 'dentro').length;
    const finished = rows.filter(visit => visit.status === 'completado').length;
    const withoutBadge = rows.filter(visit => visit.status === 'dentro' && !visit.badge_number).length;

    /** Elimina la visita seleccionada en el diálogo de confirmación. */
    const confirmDelete = () => {
        // Elimina el registro (DELETE), mantiene el scroll y cierra el diálogo al terminar.
        destroy(`/visitas/${toDelete.id}`, { preserveScroll: true, onFinish: () => setToDelete(null) });
    };

    // Renderizado: encabezado, listado en tabla y diálogo de confirmación de borrado.
    return (
        <DisenoApp>
            <Head title="Visitas" />
            <div className="space-y-6">
                {/* Encabezado: título del módulo y botón para crear. */}
                <EncabezadoPagina
                    eyebrow="Control de acceso"
                    title="Visitas"
                    description="Registra y consulta los ingresos al edificio."
                    icon={ClipboardList}
                    actions={
                        <EnlaceBoton href="/visitas/crear" icon={Plus}>
                            Registrar visita
                        </EnlaceBoton>
                    }
                />

                {/* Tarjetas de indicadores. */}
                <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <TarjetaEstadistica label="Visitas registradas" value={visits.total ?? rows.length} hint="Total histórico" icon={ClipboardList} tone="cobalt" />
                    <TarjetaEstadistica label="En edificio" value={inside} hint="En la página actual" icon={DoorOpen} tone="emerald" />
                    <TarjetaEstadistica label="Salidas registradas" value={finished} hint="En la página actual" icon={CircleCheck} tone="slate" />
                    <TarjetaEstadistica label="Dentro sin gafete" value={withoutBadge} hint="Requieren atención" icon={TicketX} tone={withoutBadge ? 'amber' : 'slate'} />
                </div>

                {/* Tarjeta con el listado. */}
                <Tarjeta className="overflow-hidden">
                    <EncabezadoTarjeta
                        title="Bitácora de visitas"
                        description="Ordenada de la entrada más reciente a la más antigua"
                        actions={
                            <>
                                <Insignia tone="emerald" dot>
                                    En edificio
                                </Insignia>
                                <Insignia tone="slate" dot>
                                    Salida registrada
                                </Insignia>
                                <Insignia tone="rose" dot>
                                    Cancelada
                                </Insignia>
                            </>
                        }
                    />
                    {/* Con registros: tabla y paginación. Sin registros: estado vacío con acción para crear. */}
                    {rows.length ? (
                        <>
                            <Tabla className="min-w-260">
                                <EncabezadoTabla columns={COLUMNS} />
                                <CuerpoTabla>
                                    {/* Una fila por registro, con sus acciones. */}
                                    {rows.map(visit => (
                                        <FilaTabla key={visit.id} tone={visitStatus(visit.status).tone}>
                                            <Celda>
                                                <div className="flex items-center gap-3">
                                                    <Avatar name={visit.visitor?.full_name} />
                                                    <div className="min-w-0">
                                                        <p className="font-semibold text-ink">{visit.visitor?.full_name}</p>
                                                        <p className="font-mono text-xs text-slate-500">{visit.visitor?.identification_number}</p>
                                                    </div>
                                                </div>
                                            </Celda>
                                            <Celda className="font-medium text-slate-700">{visit.department?.name}</Celda>
                                            <Celda className="max-w-50 truncate text-slate-700" title={visit.reason}>
                                                {visit.reason}
                                            </Celda>
                                            <Celda>
                                                {/* Sin gafete se muestra una insignia ámbar de alerta. */}
                                                {visit.badge_number ? (
                                                    <Insignia tone="cobalt" icon={Ticket} className="font-mono">
                                                        {visit.badge_number}
                                                    </Insignia>
                                                ) : (
                                                    <Insignia tone="amber" icon={TicketX}>
                                                        No asignado
                                                    </Insignia>
                                                )}
                                            </Celda>
                                            <Celda className="whitespace-nowrap text-slate-700">{formatDateTime(visit.entry_time)}</Celda>
                                            <Celda className="whitespace-nowrap text-slate-700">{formatDateTime(visit.exit_time)}</Celda>
                                            <Celda>
                                                <InsigniaEstado status={visit.status} />
                                            </Celda>
                                            <Celda align="right">
                                                <div className="flex justify-end gap-2">
                                                    <EnlaceBoton href={`/visitas/${visit.id}`} variant="ghost" size="sm" icon={Eye}>
                                                        Ver
                                                    </EnlaceBoton>
                                                    <EnlaceBoton href={`/visitas/${visit.id}/editar`} variant="secondary" size="sm" icon={Pencil}>
                                                        Editar
                                                    </EnlaceBoton>
                                                    <Boton onClick={() => setToDelete(visit)} variant="danger" size="sm" icon={Trash2}>
                                                        Eliminar
                                                    </Boton>
                                                </div>
                                            </Celda>
                                        </FilaTabla>
                                    ))}
                                </CuerpoTabla>
                            </Tabla>
                            {/* Navegación entre las páginas del listado. */}
                            <Paginacion paginator={visits} noun="visitas" />
                        </>
                    ) : (
                        <EstadoVacio
                            icon={ClipboardList}
                            title="Aún no hay visitas registradas"
                            description="Cuando una persona ingrese al edificio, regístrala aquí para llevar el control de su estancia."
                            action={
                                <EnlaceBoton href="/visitas/crear" icon={Plus}>
                                    Registrar visita
                                </EnlaceBoton>
                            }
                        />
                    )}
                </Tarjeta>
            </div>

            {/* Confirmación antes de eliminar: se abre cuando `toDelete` tiene un registro. */}
            <DialogoConfirmacion
                open={Boolean(toDelete)}
                onClose={() => setToDelete(null)}
                onConfirm={confirmDelete}
                processing={processing}
                title="¿Eliminar esta visita?"
                description={
                    toDelete && (
                        <>
                            Se eliminará el registro de <strong className="font-semibold text-ink">{toDelete.visitor?.full_name}</strong>. Si fue un error de captura, considera cambiar su estado a
                            “Cancelado” para conservar el historial.
                        </>
                    )
                }
            />
        </DisenoApp>
    );
}
