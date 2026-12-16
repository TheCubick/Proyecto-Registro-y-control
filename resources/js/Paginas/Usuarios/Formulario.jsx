/**
 * Formulario de alta y edición de usuarios
 * (`users.create` / `users.edit`).
 *
 * Envía `POST /usuarios` o `PUT /usuarios/{id}`; las reglas de validación
 * vivirán en `StoreUserRequest` y `UpdateUserRequest` (pendientes).
 *
 * @param {Object} props
 * @param {Object} [props.user] Usuario a editar; si no existe, el formulario es de alta.
 */
import { Head, useForm } from '@inertiajs/react';
import { KeyRound, Mail, ShieldCheck, User, UserCog } from 'lucide-react';
import CampoFormulario, { CampoSeleccion, CampoTexto } from '../../Componentes/Formularios/CampoFormulario';
import ContenedorFormulario, { AccionesFormulario } from '../../Componentes/Formularios/ContenedorFormulario';
import DisenoApp from '../../Disenos/DisenoApp';

export default function Formulario({ user }) {
    // Si el registro llega por props el formulario edita; si no, crea uno nuevo.
    const editing = Boolean(user);
    // Estado del formulario: datos existentes (edición) o campos vacíos (alta); la contraseña nunca se precarga.
    const form = useForm({
        name: user?.name ?? '',
        email: user?.email ?? '',
        password: '',
        role: user?.role ?? 'guardia',
    });

    /** @param {import('react').FormEvent} event */
    const submit = event => {
        // Evita el envío nativo del navegador; Inertia manda la petición sin recargar la página.
        event.preventDefault();
        // En edición, una contraseña vacía significa "no cambiarla": se omite del envío.
        form.transform(data => (editing && !data.password ? { ...data, password: undefined } : data));
        // PUT para actualizar, POST para crear.
        editing ? form.put(`/usuarios/${user.id}`) : form.post('/usuarios');
    };

    // Renderizado: un campo por dato; los errores del servidor se muestran bajo cada campo.
    return (
        <DisenoApp>
            <Head title={editing ? 'Editar usuario' : 'Nuevo usuario'} />
            <ContenedorFormulario
                title={editing ? 'Editar usuario' : 'Nuevo usuario'}
                subtitle="Completa los datos de la cuenta y asigna su rol."
                icon={UserCog}
                onSubmit={submit}
            >
                <CampoFormulario id="name" label="Nombre completo" error={form.errors.name}>
                    <CampoTexto
                        id="name"
                        icon={User}
                        value={form.data.name}
                        onChange={e => form.setData('name', e.target.value)}
                        error={form.errors.name}
                        placeholder="Ej. María López"
                        required
                    />
                </CampoFormulario>
                <CampoFormulario id="email" label="Correo electrónico" error={form.errors.email}>
                    <CampoTexto
                        id="email"
                        type="email"
                        icon={Mail}
                        value={form.data.email}
                        onChange={e => form.setData('email', e.target.value)}
                        error={form.errors.email}
                        placeholder="Ej. usuario@institucion.mx"
                        required
                    />
                </CampoFormulario>
                {/* Rol: define los permisos (admin | recepcion | guardia). */}
                <CampoFormulario id="role" label="Rol" error={form.errors.role}>
                    <CampoSeleccion
                        id="role"
                        icon={ShieldCheck}
                        value={form.data.role}
                        onChange={e => form.setData('role', e.target.value)}
                        error={form.errors.role}
                        required
                    >
                        <option value="admin">Administrador</option>
                        <option value="recepcion">Recepción</option>
                        <option value="guardia">Guardia</option>
                    </CampoSeleccion>
                </CampoFormulario>
                {/* Contraseña: obligatoria al crear; al editar solo se envía si se escribe una nueva. */}
                <CampoFormulario
                    id="password"
                    label="Contraseña"
                    error={form.errors.password}
                    hint={editing ? 'Déjala vacía para conservar la actual.' : undefined}
                    optional={editing}
                >
                    <CampoTexto
                        id="password"
                        type="password"
                        icon={KeyRound}
                        value={form.data.password}
                        onChange={e => form.setData('password', e.target.value)}
                        error={form.errors.password}
                        placeholder="Mínimo 8 caracteres"
                        autoComplete="new-password"
                        required={!editing}
                    />
                </CampoFormulario>
                {/* Botones Cancelar y Guardar/Actualizar. */}
                <AccionesFormulario cancelHref="/usuarios" processing={form.processing} editing={editing} />
            </ContenedorFormulario>
        </DisenoApp>
    );
}
