/**
 * Formulario de alta y edición de visitantes (`visitors.create` / `visitors.edit`).
 *
 * Envía `POST /visitantes` o `PUT /visitantes/{id}`; las reglas de validación
 * viven en `StoreVisitorRequest` y `UpdateVisitorRequest`.
 *
 * @param {Object} props
 * @param {Object} [props.visitor] Visitante a editar; si no existe, el formulario es de alta.
 */
import { Head, useForm } from '@inertiajs/react';
import { IdCard, Phone, UserRound, UserPlus } from 'lucide-react';
import CampoFormulario, { CampoTexto } from '../../Componentes/Formularios/CampoFormulario';
import ContenedorFormulario, { AccionesFormulario } from '../../Componentes/Formularios/ContenedorFormulario';
import DisenoApp from '../../Disenos/DisenoApp';

export default function Formulario({ visitor }) {
    // Si el registro llega por props el formulario edita; si no, crea uno nuevo.
    const editing = Boolean(visitor);
    // Estado del formulario: datos existentes (edición) o campos vacíos (alta).
    const form = useForm({ full_name: visitor?.full_name ?? '', identification_number: visitor?.identification_number ?? '', phone: visitor?.phone ?? '' });

    /** @param {import('react').FormEvent} event */
    const submit = event => {
        // Evita el envío nativo del navegador; Inertia manda la petición sin recargar la página.
        event.preventDefault();
        // PUT para actualizar, POST para crear.
        editing ? form.put(`/visitantes/${visitor.id}`) : form.post('/visitantes');
    };

    // Renderizado: un campo por dato; los errores del servidor se muestran bajo cada campo.
    return (
        <DisenoApp>
            <Head title={editing ? 'Editar visitante' : 'Nuevo visitante'} />
            <ContenedorFormulario
                title={editing ? 'Editar visitante' : 'Nuevo visitante'}
                subtitle="Completa los datos de la persona tal como aparecen en su identificación."
                icon={UserPlus}
                onSubmit={submit}
            >
                <CampoFormulario id="full_name" label="Nombre completo" error={form.errors.full_name}>
                    <CampoTexto
                        id="full_name"
                        icon={UserRound}
                        value={form.data.full_name}
                        onChange={e => form.setData('full_name', e.target.value)}
                        error={form.errors.full_name}
                        placeholder="Ej. María López Hernández"
                        autoComplete="name"
                        required
                    />
                </CampoFormulario>
                <CampoFormulario id="identification_number" label="Número de identificación" error={form.errors.identification_number} hint="INE, licencia de conducir o credencial institucional.">
                    <CampoTexto
                        id="identification_number"
                        icon={IdCard}
                        value={form.data.identification_number}
                        onChange={e => form.setData('identification_number', e.target.value)}
                        error={form.errors.identification_number}
                        placeholder="Ej. LOHM900101"
                        required
                    />
                </CampoFormulario>
                <CampoFormulario id="phone" label="Teléfono" error={form.errors.phone} optional>
                    <CampoTexto
                        id="phone"
                        type="tel"
                        icon={Phone}
                        value={form.data.phone}
                        onChange={e => form.setData('phone', e.target.value)}
                        error={form.errors.phone}
                        placeholder="Ej. 961 123 4567"
                        autoComplete="tel"
                    />
                </CampoFormulario>
                {/* Botones Cancelar y Guardar/Actualizar. */}
                <AccionesFormulario cancelHref="/visitantes" processing={form.processing} editing={editing} />
            </ContenedorFormulario>
        </DisenoApp>
    );
}
