/**
 * Detalle de un usuario (`users.show`).
 *
 * @param {Object} props
 * @param {Object} props.user Usuario con `name`, `email`, `role` y fechas.
 */
import { Head } from '@inertiajs/react';
import { ArrowLeft, CalendarDays, Mail, Pencil, RefreshCw, ShieldCheck } from 'lucide-react';
import Avatar from '../../Componentes/Interfaz/Avatar';
import Insignia from '../../Componentes/Interfaz/Insignia';
import { EnlaceBoton } from '../../Componentes/Interfaz/Boton';
import Tarjeta from '../../Componentes/Interfaz/Tarjeta';
import DatoDetalle from '../../Componentes/Interfaz/DatoDetalle';
import { formatDateTime } from '../../utilidades/formato';
import DisenoApp from '../../Disenos/DisenoApp';

// Etiqueta y color de la insignia según `users.role` (igual que en el listado).
const ROLES = {
    admin: { label: 'Administrador', tone: 'amber' },
    recepcion: { label: 'Recepción', tone: 'sky' },
    guardia: { label: 'Guardia', tone: 'slate' },
};

export default function Detalle({ user }) {
    // Rol del usuario; si llega un valor desconocido se muestra tal cual.
    const role = ROLES[user.role] ?? { label: user.role, tone: 'slate' };

    // Renderizado: ficha de solo lectura del usuario.
    return (
        <DisenoApp>
            <Head title={user.name} />
            <div className="mx-auto max-w-3xl space-y-6">
                {/* Regreso al listado. */}
                <EnlaceBoton href="/usuarios" variant="ghost" size="sm" icon={ArrowLeft}>
                    Volver a usuarios
                </EnlaceBoton>

                {/* Ficha: banner, avatar con nombre, botón Editar y datos. */}
                <Tarjeta className="overflow-hidden">
                    <div className="h-20 bg-linear-to-r from-amber-500 to-cobalt-600" aria-hidden="true" />
                    <div className="px-6 pb-6">
                        <div className="-mt-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                            <div className="flex items-end gap-4">
                                <Avatar name={user.name} size="lg" />
                                <div className="pb-1">
                                    <p className="text-xs font-semibold uppercase tracking-[0.16em] text-amber-600">Usuario</p>
                                    <h1 className="text-2xl font-bold tracking-tight text-ink">{user.name}</h1>
                                </div>
                            </div>
                            <EnlaceBoton href={`/usuarios/${user.id}/editar`} icon={Pencil}>
                                Editar
                            </EnlaceBoton>
                        </div>

                        {/* Datos del usuario: correo, rol y fechas. */}
                        <dl className="mt-8 grid gap-6 border-t border-slate-100 pt-6 sm:grid-cols-2">
                            <DatoDetalle icon={Mail} label="Correo electrónico">
                                {user.email}
                            </DatoDetalle>
                            <DatoDetalle icon={ShieldCheck} label="Rol">
                                <Insignia tone={role.tone}>{role.label}</Insignia>
                            </DatoDetalle>
                            <DatoDetalle icon={CalendarDays} label="Fecha de registro">
                                {formatDateTime(user.created_at)}
                            </DatoDetalle>
                            <DatoDetalle icon={RefreshCw} label="Última actualización">
                                {formatDateTime(user.updated_at)}
                            </DatoDetalle>
                        </dl>
                    </div>
                </Tarjeta>
            </div>
        </DisenoApp>
    );
}
