/**
 * Detalle de un visitante (`visitors.show`).
 *
 * @param {Object} props
 * @param {Object} props.visitor Visitante con `full_name`, `identification_number`, `phone` y fechas.
 */
import { Head } from '@inertiajs/react';
import { ArrowLeft, CalendarDays, IdCard, Pencil, Phone, RefreshCw } from 'lucide-react';
import Avatar from '../../Componentes/Interfaz/Avatar';
import Insignia from '../../Componentes/Interfaz/Insignia';
import { EnlaceBoton } from '../../Componentes/Interfaz/Boton';
import Tarjeta from '../../Componentes/Interfaz/Tarjeta';
import DatoDetalle from '../../Componentes/Interfaz/DatoDetalle';
import { formatDateTime } from '../../utilidades/formato';
import DisenoApp from '../../Disenos/DisenoApp';

export default function Detalle({ visitor }) {
    // Renderizado: ficha de solo lectura del visitante.
    return (
        <DisenoApp>
            <Head title={visitor.full_name} />
            <div className="mx-auto max-w-3xl space-y-6">
                {/* Regreso al listado. */}
                <EnlaceBoton href="/visitantes" variant="ghost" size="sm" icon={ArrowLeft}>
                    Volver a visitantes
                </EnlaceBoton>

                {/* Ficha: banner, avatar con nombre, botón Editar y datos. */}
                <Tarjeta className="overflow-hidden">
                    <div className="h-20 bg-linear-to-r from-cobalt-600 to-sky-500" aria-hidden="true" />
                    <div className="px-6 pb-6">
                        <div className="-mt-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                            <div className="flex items-end gap-4">
                                <Avatar name={visitor.full_name} size="lg" />
                                <div className="pb-1">
                                    <p className="text-xs font-semibold uppercase tracking-[0.16em] text-cobalt-600">Visitante</p>
                                    <h1 className="text-2xl font-bold tracking-tight text-ink">{visitor.full_name}</h1>
                                </div>
                            </div>
                            <EnlaceBoton href={`/visitantes/${visitor.id}/editar`} icon={Pencil}>
                                Editar
                            </EnlaceBoton>
                        </div>

                        {/* Datos del visitante; «No registrado» si no tiene teléfono. */}
                        <dl className="mt-8 grid gap-6 border-t border-slate-100 pt-6 sm:grid-cols-2">
                            <DatoDetalle icon={IdCard} label="Identificación">
                                <span className="font-mono">{visitor.identification_number}</span>
                            </DatoDetalle>
                            <DatoDetalle icon={Phone} label="Teléfono">
                                {visitor.phone || <Insignia tone="slate">No registrado</Insignia>}
                            </DatoDetalle>
                            <DatoDetalle icon={CalendarDays} label="Fecha de registro">
                                {formatDateTime(visitor.created_at)}
                            </DatoDetalle>
                            <DatoDetalle icon={RefreshCw} label="Última actualización">
                                {formatDateTime(visitor.updated_at)}
                            </DatoDetalle>
                        </dl>
                    </div>
                </Tarjeta>
            </div>
        </DisenoApp>
    );
}
