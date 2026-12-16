/**
 * Detalle de una visita (`visits.show`).
 *
 * @param {Object} props
 * @param {Object} props.visit Visita con sus relaciones `visitor`, `department` y `user`.
 */
import { Head } from '@inertiajs/react';
import { ArrowLeft, Building2, Hourglass, IdCard, LogIn, LogOut, MapPin, MessageSquareText, Pencil, Ticket, UserCheck, UserRound } from 'lucide-react';
import Avatar from '../../Componentes/Interfaz/Avatar';
import Insignia, { InsigniaEstado } from '../../Componentes/Interfaz/Insignia';
import { EnlaceBoton } from '../../Componentes/Interfaz/Boton';
import Tarjeta, { EncabezadoTarjeta } from '../../Componentes/Interfaz/Tarjeta';
import DatoDetalle from '../../Componentes/Interfaz/DatoDetalle';
import { formatDateTime, formatDuration } from '../../utilidades/formato';
import DisenoApp from '../../Disenos/DisenoApp';

export default function Detalle({ visit }) {
    // Visita en curso: estado «dentro» y sin hora de salida.
    const inside = visit.status === 'dentro' && !visit.exit_time;
    // Duración legible; si la visita sigue dentro se calcula hasta el momento actual.
    const duration = formatDuration(visit.entry_time, visit.exit_time);

    // Renderizado: ficha de solo lectura de la visita.
    return (
        <DisenoApp>
            <Head title="Detalle de visita" />
            <div className="mx-auto max-w-4xl space-y-6">
                {/* Regreso al listado. */}
                <EnlaceBoton href="/visitas" variant="ghost" size="sm" icon={ArrowLeft}>
                    Volver a visitas
                </EnlaceBoton>

                {/* Encabezado: visitante, estado y botón Editar. */}
                <Tarjeta className="p-6">
                    <div className="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                        <div className="flex items-center gap-4">
                            <Avatar name={visit.visitor?.full_name} size="lg" />
                            <div>
                                <p className="text-xs font-semibold uppercase tracking-[0.16em] text-cobalt-600">Visita #{visit.id}</p>
                                <h1 className="text-2xl font-bold tracking-tight text-ink">{visit.visitor?.full_name}</h1>
                                <div className="mt-2">
                                    <InsigniaEstado status={visit.status} />
                                </div>
                            </div>
                        </div>
                        <EnlaceBoton href={`/visitas/${visit.id}/editar`} icon={Pencil}>
                            Editar
                        </EnlaceBoton>
                    </div>
                </Tarjeta>

                <div className="grid gap-6 lg:grid-cols-5">
                    {/* Datos del registro: visitante, destino, gafete, responsable y motivo. */}
                    <Tarjeta className="lg:col-span-3">
                        <EncabezadoTarjeta title="Datos del registro" icon={MessageSquareText} />
                        <dl className="grid gap-6 p-6 sm:grid-cols-2">
                            <DatoDetalle icon={IdCard} label="Identificación">
                                <span className="font-mono">{visit.visitor?.identification_number}</span>
                            </DatoDetalle>
                            <DatoDetalle icon={Building2} label="Departamento">
                                {visit.department?.name}
                            </DatoDetalle>
                            <DatoDetalle icon={MapPin} label="Ubicación">
                                {visit.department?.building_floor}
                            </DatoDetalle>
                            <DatoDetalle icon={Ticket} label="Gafete">
                                {visit.badge_number ? (
                                    <span className="font-mono">{visit.badge_number}</span>
                                ) : (
                                    <Insignia tone="amber">No asignado</Insignia>
                                )}
                            </DatoDetalle>
                            <DatoDetalle icon={UserCheck} label="Usuario responsable">
                                {visit.user?.name}
                            </DatoDetalle>
                            <DatoDetalle icon={UserRound} label="Motivo">
                                {visit.reason}
                            </DatoDetalle>
                        </dl>
                    </Tarjeta>

                    {/* Línea de tiempo: entrada, salida y duración. */}
                    <Tarjeta className="lg:col-span-2">
                        <EncabezadoTarjeta title="Tiempos de estancia" icon={Hourglass} tone="emerald" />
                        <ol className="relative space-y-6 p-6">
                            <span className="absolute bottom-12 left-9.75 top-12 w-px bg-slate-200" aria-hidden="true" />
                            <li className="relative flex gap-3">
                                <span className="z-10 inline-flex size-8 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-4 ring-surface">
                                    <LogIn className="size-4" aria-hidden="true" />
                                </span>
                                <div>
                                    <p className="text-xs font-medium uppercase tracking-[0.06em] text-slate-400">Entrada</p>
                                    <p className="mt-0.5 text-sm font-semibold text-ink">{formatDateTime(visit.entry_time)}</p>
                                </div>
                            </li>
                            <li className="relative flex gap-3">
                                <span className={`z-10 inline-flex size-8 items-center justify-center rounded-full ring-4 ring-surface ${visit.exit_time ? 'bg-slate-100 text-slate-600' : 'bg-amber-50 text-amber-600'}`}>
                                    <LogOut className="size-4" aria-hidden="true" />
                                </span>
                                <div>
                                    <p className="text-xs font-medium uppercase tracking-[0.06em] text-slate-400">Salida</p>
                                    <p className="mt-0.5 text-sm font-semibold text-ink">{formatDateTime(visit.exit_time, 'Sin salida registrada')}</p>
                                </div>
                            </li>
                        </ol>
                        {/* La duración solo se muestra si las fechas son válidas. */}
                        {duration && (
                            <div className="mx-6 mb-6 rounded-xl bg-slate-50 px-4 py-3 text-sm ring-1 ring-inset ring-slate-200">
                                <span className="text-slate-500">{inside ? 'Tiempo en el edificio:' : 'Duración de la visita:'}</span>{' '}
                                <span className="font-semibold text-ink">{duration}</span>
                            </div>
                        )}
                    </Tarjeta>
                </div>
            </div>
        </DisenoApp>
    );
}
