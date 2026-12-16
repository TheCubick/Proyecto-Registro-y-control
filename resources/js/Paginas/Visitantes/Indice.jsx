/**
 * Listado de visitantes (`visitors.index`).
 *
 * @param {Object} props
 * @param {Object} props.visitors Paginador de Laravel con los visitantes (`data`, `links`, `total`...).
 */
import { Head, useForm } from '@inertiajs/react';
import { CalendarDays, Eye, IdCard, Pencil, Phone, Settings2, Trash2, UserPlus, UserRound, Users } from 'lucide-react';
import { useState } from 'react';
import Avatar from '../../Componentes/Interfaz/Avatar';
import Insignia from '../../Componentes/Interfaz/Insignia';
import Boton, { EnlaceBoton } from '../../Componentes/Interfaz/Boton';
import Tarjeta, { EncabezadoTarjeta } from '../../Componentes/Interfaz/Tarjeta';
import EstadoVacio from '../../Componentes/Interfaz/EstadoVacio';
import { DialogoConfirmacion } from '../../Componentes/Interfaz/Modal';
import EncabezadoPagina from '../../Componentes/Interfaz/EncabezadoPagina';
import Paginacion from '../../Componentes/Interfaz/Paginacion';
import Tabla, { CuerpoTabla, EncabezadoTabla, FilaTabla, Celda } from '../../Componentes/Interfaz/Tabla';
import { formatDate } from '../../utilidades/formato';
import DisenoApp from '../../Disenos/DisenoApp';

const COLUMNS = [
    { label: 'Nombre completo', icon: UserRound },
    { label: 'Identificación', icon: IdCard },
    { label: 'Teléfono', icon: Phone },
    { label: 'Registro', icon: CalendarDays },
    { label: 'Acciones', icon: Settings2, align: 'right' },
];

export default function Indice({ visitors }) {
    // Formulario sin campos: solo se usa su método `delete` y su estado `processing` para eliminar registros.
    const { delete: destroy, processing } = useForm();
    // Registro seleccionado para eliminar; mientras no sea null se muestra el diálogo de confirmación.
    const [toDelete, setToDelete] = useState(null);
    // El controlador envía un paginador (con `.data`); si llegara un arreglo simple se usa tal cual.
    const rows = visitors.data ?? visitors;

    /** Elimina al visitante seleccionado en el diálogo de confirmación. */
    const confirmDelete = () => {
        // Elimina el registro (DELETE), mantiene el scroll y cierra el diálogo al terminar.
        destroy(`/visitantes/${toDelete.id}`, { preserveScroll: true, onFinish: () => setToDelete(null) });
    };

    // Renderizado: encabezado, listado en tabla y diálogo de confirmación de borrado.
    return (
        <DisenoApp>
            <Head title="Visitantes" />
            <div className="space-y-6">
                {/* Encabezado: título del módulo y botón para crear. */}
                <EncabezadoPagina
                    eyebrow="Directorio operativo"
                    title="Visitantes"
                    description="Catálogo de personas externas autorizadas para ingresar."
                    icon={Users}
                    tone="sky"
                    actions={
                        <EnlaceBoton href="/visitantes/crear" icon={UserPlus}>
                            Nuevo visitante
                        </EnlaceBoton>
                    }
                />

                {/* Tarjeta con el listado. */}
                <Tarjeta className="overflow-hidden">
                    <EncabezadoTarjeta
                        title="Listado registrado"
                        description="Ordenado del registro más reciente al más antiguo"
                        actions={<Insignia tone="sky">{visitors.total ?? rows.length} visitantes</Insignia>}
                    />
                    {/* Con registros: tabla y paginación. Sin registros: estado vacío con acción para crear. */}
                    {rows.length ? (
                        <>
                            <Tabla className="min-w-190">
                                <EncabezadoTabla columns={COLUMNS} />
                                <CuerpoTabla>
                                    {/* Una fila por registro, con sus acciones. */}
                                    {rows.map(visitor => (
                                        <FilaTabla key={visitor.id}>
                                            <Celda>
                                                <div className="flex items-center gap-3">
                                                    <Avatar name={visitor.full_name} />
                                                    <span className="font-semibold text-ink">{visitor.full_name}</span>
                                                </div>
                                            </Celda>
                                            <Celda>
                                                <span className="rounded-md bg-slate-100 px-2 py-1 font-mono text-xs font-medium text-slate-700">{visitor.identification_number}</span>
                                            </Celda>
                                            <Celda className="text-slate-700">{visitor.phone || <Insignia tone="slate">No registrado</Insignia>}</Celda>
                                            <Celda className="text-slate-600">{formatDate(visitor.created_at)}</Celda>
                                            <Celda align="right">
                                                <div className="flex justify-end gap-2">
                                                    <EnlaceBoton href={`/visitantes/${visitor.id}`} variant="ghost" size="sm" icon={Eye}>
                                                        Ver
                                                    </EnlaceBoton>
                                                    <EnlaceBoton href={`/visitantes/${visitor.id}/editar`} variant="secondary" size="sm" icon={Pencil}>
                                                        Editar
                                                    </EnlaceBoton>
                                                    <Boton onClick={() => setToDelete(visitor)} variant="danger" size="sm" icon={Trash2}>
                                                        Eliminar
                                                    </Boton>
                                                </div>
                                            </Celda>
                                        </FilaTabla>
                                    ))}
                                </CuerpoTabla>
                            </Tabla>
                            {/* Navegación entre las páginas del listado. */}
                            <Paginacion paginator={visitors} noun="visitantes" />
                        </>
                    ) : (
                        <EstadoVacio
                            icon={Users}
                            title="Aún no hay visitantes registrados"
                            description="Registra a la primera persona para poder crear visitas a su nombre."
                            action={
                                <EnlaceBoton href="/visitantes/crear" icon={UserPlus}>
                                    Crear visitante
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
                title={`¿Eliminar a ${toDelete?.full_name}?`}
                description="También se eliminarán todas sus visitas registradas. Esta acción no se puede deshacer."
            />
        </DisenoApp>
    );
}
