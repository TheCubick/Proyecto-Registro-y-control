/**
 * Listado de departamentos (`departments.index`).
 *
 * @param {Object} props
 * @param {Object} props.departments Paginador de Laravel con los departamentos (`data`, `links`, `total`...).
 */
import { Head, useForm } from '@inertiajs/react';
import { Building2, CalendarDays, MapPin, Pencil, Plus, Settings2, Trash2 } from 'lucide-react';
import { useState } from 'react';
import Insignia from '../../Componentes/Interfaz/Insignia';
import Boton, { EnlaceBoton } from '../../Componentes/Interfaz/Boton';
import Tarjeta, { EncabezadoTarjeta } from '../../Componentes/Interfaz/Tarjeta';
import EstadoVacio from '../../Componentes/Interfaz/EstadoVacio';
import IconoCuadro from '../../Componentes/Interfaz/IconoCuadro';
import { DialogoConfirmacion } from '../../Componentes/Interfaz/Modal';
import EncabezadoPagina from '../../Componentes/Interfaz/EncabezadoPagina';
import Paginacion from '../../Componentes/Interfaz/Paginacion';
import Tabla, { CuerpoTabla, EncabezadoTabla, FilaTabla, Celda } from '../../Componentes/Interfaz/Tabla';
import { formatDate } from '../../utilidades/formato';
import DisenoApp from '../../Disenos/DisenoApp';

const COLUMNS = [
    { label: 'Departamento', icon: Building2 },
    { label: 'Edificio / Piso', icon: MapPin },
    { label: 'Alta', icon: CalendarDays },
    { label: 'Acciones', icon: Settings2, align: 'right' },
];

export default function Indice({ departments }) {
    const { delete: destroy, processing } = useForm();
    const [toDelete, setToDelete] = useState(null);
    const rows = departments.data ?? departments;

    /** Elimina el departamento seleccionado en el diálogo de confirmación. */
    const confirmDelete = () => {
        destroy(`/departamentos/${toDelete.id}`, { preserveScroll: true, onFinish: () => setToDelete(null) });
    };

    return (
        <DisenoApp>
            <Head title="Departamentos" />
            <div className="space-y-6">
                <EncabezadoPagina
                    eyebrow="Directorio operativo"
                    title="Departamentos"
                    description="Administra las áreas del edificio y su ubicación."
                    icon={Building2}
                    tone="violet"
                    actions={
                        <EnlaceBoton href="/departamentos/crear" icon={Plus}>
                            Nuevo departamento
                        </EnlaceBoton>
                    }
                />

                <Tarjeta className="overflow-hidden">
                    <EncabezadoTarjeta
                        title="Listado registrado"
                        description="Áreas disponibles como destino de las visitas"
                        actions={<Insignia tone="violet">{departments.total ?? rows.length} departamentos</Insignia>}
                    />
                    {rows.length ? (
                        <>
                            <Tabla className="min-w-160">
                                <EncabezadoTabla columns={COLUMNS} />
                                <CuerpoTabla>
                                    {rows.map(department => (
                                        <FilaTabla key={department.id}>
                                            <Celda>
                                                <div className="flex items-center gap-3">
                                                    <IconoCuadro icon={Building2} tone="violet" size="sm" />
                                                    <span className="font-semibold text-ink">{department.name}</span>
                                                </div>
                                            </Celda>
                                            <Celda className="text-slate-700">{department.building_floor}</Celda>
                                            <Celda className="text-slate-600">{formatDate(department.created_at)}</Celda>
                                            <Celda align="right">
                                                <div className="flex justify-end gap-2">
                                                    <EnlaceBoton href={`/departamentos/${department.id}/editar`} variant="secondary" size="sm" icon={Pencil}>
                                                        Editar
                                                    </EnlaceBoton>
                                                    <Boton onClick={() => setToDelete(department)} variant="danger" size="sm" icon={Trash2}>
                                                        Eliminar
                                                    </Boton>
                                                </div>
                                            </Celda>
                                        </FilaTabla>
                                    ))}
                                </CuerpoTabla>
                            </Tabla>
                            <Paginacion paginator={departments} noun="departamentos" />
                        </>
                    ) : (
                        <EstadoVacio
                            icon={Building2}
                            title="Aún no hay departamentos registrados"
                            description="Registra las áreas del edificio para poder asignarlas como destino de las visitas."
                            action={
                                <EnlaceBoton href="/departamentos/crear" icon={Plus}>
                                    Crear departamento
                                </EnlaceBoton>
                            }
                        />
                    )}
                </Tarjeta>
            </div>

            <DialogoConfirmacion
                open={Boolean(toDelete)}
                onClose={() => setToDelete(null)}
                onConfirm={confirmDelete}
                processing={processing}
                title={`¿Eliminar "${toDelete?.name}"?`}
                description="También se eliminarán todas las visitas registradas a este departamento. Esta acción no se puede deshacer."
            />
        </DisenoApp>
    );
}
