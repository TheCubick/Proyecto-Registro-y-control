/**
 * Listado de usuarios (`users.index`).
 *
 * @param {Object} props
 * @param {Object} props.users Paginador de Laravel con los usuarios (`data`, `links`, `total`...).
 */
import { Head, useForm } from "@inertiajs/react";
import {
    CalendarDays,
    Mail,
    Pencil,
    Plus,
    Settings2,
    ShieldCheck,
    Trash2,
    User,
    UserCog,
} from "lucide-react";
import { useState } from "react";
import Insignia from "../../Componentes/Interfaz/Insignia";
import Avatar from "../../Componentes/Interfaz/Avatar";
import Boton, { EnlaceBoton } from "../../Componentes/Interfaz/Boton";
import Tarjeta, { EncabezadoTarjeta } from "../../Componentes/Interfaz/Tarjeta";
import EstadoVacio from "../../Componentes/Interfaz/EstadoVacio";
import { DialogoConfirmacion } from "../../Componentes/Interfaz/Modal";
import EncabezadoPagina from "../../Componentes/Interfaz/EncabezadoPagina";
import Paginacion from "../../Componentes/Interfaz/Paginacion";
import Tabla, {
    CuerpoTabla,
    EncabezadoTabla,
    FilaTabla,
    Celda,
} from "../../Componentes/Interfaz/Tabla";
import { formatDate } from "../../utilidades/formato";
import DisenoApp from "../../Disenos/DisenoApp";

// Columnas de la tabla (etiqueta e icono del encabezado).
const COLUMNS = [
    { label: "Usuario", icon: User },
    { label: "Correo", icon: Mail },
    { label: "Rol", icon: ShieldCheck },
    { label: "Alta", icon: CalendarDays },
    { label: "Acciones", icon: Settings2, align: "right" },
];

// Etiqueta y color de la insignia según `users.role`.
const ROLES = {
    admin: { label: "Administrador", tone: "amber" },
    recepcion: { label: "Recepción", tone: "sky" },
    guardia: { label: "Guardia", tone: "slate" },
};

export default function Indice({ users }) {
    // Formulario sin campos: solo se usa su método `delete` y su estado `processing` para eliminar registros.
    const { delete: destroy, processing } = useForm();
    // Registro seleccionado para eliminar; mientras no sea null se muestra el diálogo de confirmación.
    const [toDelete, setToDelete] = useState(null);
    // El controlador envía un paginador (con `.data`); si llegara un arreglo simple se usa tal cual.
    const rows = users.data ?? users;

    /** Elimina el usuario seleccionado en el diálogo de confirmación. */
    const confirmDelete = () => {
        // Elimina el registro (DELETE), mantiene el scroll y cierra el diálogo al terminar.
        destroy(`/usuarios/${toDelete.id}`, {
            preserveScroll: true,
            onFinish: () => setToDelete(null),
        });
    };

    // Renderizado: encabezado, listado en tabla y diálogo de confirmación de borrado.
    return (
        <DisenoApp>
            <Head title="Usuarios" />
            <div className="space-y-6">
                {/* Encabezado: título del módulo y botón para crear. */}
                <EncabezadoPagina
                    eyebrow="Acceso y permisos"
                    title="Usuarios"
                    description="Administra las cuentas del personal y su rol en el sistema."
                    icon={UserCog}
                    tone="amber"
                    actions={
                        <EnlaceBoton href="/usuarios/crear" icon={Plus}>
                            Nuevo usuario
                        </EnlaceBoton>
                    }
                />

                {/* Tarjeta con el listado. */}
                <Tarjeta className="overflow-hidden">
                    <EncabezadoTarjeta
                        title="Listado registrado"
                        description="Personal con acceso al sistema (administrador, recepción o guardia)"
                        actions={
                            <Insignia tone="amber">
                                {users.total ?? rows.length} usuarios
                            </Insignia>
                        }
                    />
                    {/* Con registros: tabla y paginación. Sin registros: estado vacío con acción para crear. */}
                    {rows.length ? (
                        <>
                            <Tabla className="min-w-176">
                                <EncabezadoTabla columns={COLUMNS} />
                                <CuerpoTabla>
                                    {/* Una fila por registro, con sus acciones. */}
                                    {rows.map((user) => (
                                        <FilaTabla key={user.id}>
                                            <Celda>
                                                <div className="flex items-center gap-3">
                                                    <Avatar name={user.name} />
                                                    <span className="font-semibold text-ink">
                                                        {user.name}
                                                    </span>
                                                </div>
                                            </Celda>
                                            <Celda className="text-slate-700">
                                                {user.email}
                                            </Celda>
                                            <Celda>
                                                {/* Insignia del rol; si llega un valor desconocido se muestra tal cual. */}
                                                <Insignia
                                                    tone={
                                                        ROLES[user.role]
                                                            ?.tone ?? "slate"
                                                    }
                                                >
                                                    {ROLES[user.role]?.label ??
                                                        user.role}
                                                </Insignia>
                                            </Celda>
                                            <Celda className="text-slate-600">
                                                {formatDate(user.created_at)}
                                            </Celda>
                                            <Celda align="right">
                                                <div className="flex justify-end gap-2">
                                                    <EnlaceBoton
                                                        href={`/usuarios/${user.id}/editar`}
                                                        variant="secondary"
                                                        size="sm"
                                                        icon={Pencil}
                                                    >
                                                        Editar
                                                    </EnlaceBoton>
                                                    <Boton
                                                        onClick={() =>
                                                            setToDelete(user)
                                                        }
                                                        variant="danger"
                                                        size="sm"
                                                        icon={Trash2}
                                                    >
                                                        Eliminar
                                                    </Boton>
                                                </div>
                                            </Celda>
                                        </FilaTabla>
                                    ))}
                                </CuerpoTabla>
                            </Tabla>
                            {/* Navegación entre las páginas del listado. */}
                            <Paginacion paginator={users} noun="usuarios" />
                        </>
                    ) : (
                        <EstadoVacio
                            icon={UserCog}
                            title="Aún no hay usuarios registrados"
                            description="Registra al personal que operará el sistema y asígnale un rol."
                            action={
                                <EnlaceBoton href="/usuarios/crear" icon={Plus}>
                                    Crear usuario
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
                title={`¿Eliminar a "${toDelete?.name}"?`}
                description="También se eliminarán todas las visitas registradas por este usuario. Esta acción no se puede deshacer."
            />
        </DisenoApp>
    );
}
