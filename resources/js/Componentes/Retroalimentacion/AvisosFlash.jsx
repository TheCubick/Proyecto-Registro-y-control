/**
 * Notificaciones globales (sonner).
 *
 * - Éxito: el mensaje flash que el backend guarda con `redirect()->with('message', ...)`
 *   y que `HandleInertiaRequests` comparte en `props.flash.message`.
 * - Error: los errores de validación de las FormRequests (`props.errors`).
 */
import { usePage } from '@inertiajs/react';
import { useEffect } from 'react';
import { Toaster, toast } from 'sonner';

export default function AvisosFlash() {
    // `flash` y `errors` los comparte el servidor en las props de cada página de Inertia.
    const { flash, errors } = usePage().props;

    // Cada visita de Inertia entrega objetos nuevos, por lo que cada efecto se
    // ejecuta una vez por respuesta aunque el texto se repita.
    // Efecto 1: muestra un aviso verde cuando el servidor envía un mensaje de éxito.
    useEffect(() => {
        if (flash?.message) {
            toast.success('Operación exitosa', { description: flash.message });
        }
    }, [flash]);

    // Efecto 2: muestra un aviso rojo con el número de campos inválidos (errores de validación).
    useEffect(() => {
        const count = Object.keys(errors ?? {}).length;

        if (count) {
            toast.error('Revisa la información', {
                description: count === 1 ? 'Hay 1 campo por corregir.' : `Hay ${count} campos por corregir.`,
            });
        }
    }, [errors]);

    // Contenedor que dibuja los avisos; se monta una sola vez en DisenoApp.
    return (
        <Toaster
            position="top-right"
            richColors
            closeButton
            offset={20}
            toastOptions={{
                className: 'font-sans rounded-2xl! border! shadow-xl! shadow-ink/10!',
                duration: 4500,
            }}
        />
    );
}
