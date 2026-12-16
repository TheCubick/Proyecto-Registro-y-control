/**
 * Ventanas modales con entrada tipo resorte (spring).
 *
 * `Modal` es el contenedor genérico; `DialogoConfirmacion` es la confirmación de acciones
 * destructivas que sustituye a `window.confirm`.
 */
import { AnimatePresence, m } from 'framer-motion';
import { TriangleAlert } from 'lucide-react';
import { useEffect, useId, useRef } from 'react';
import { createPortal } from 'react-dom';
import { bouncySpring } from '../../utilidades/movimiento';
import Boton from './Boton';

/**
 * Modal accesible: se cierra con Esc o al hacer clic en el fondo, bloquea el
 * desplazamiento de la página y enfoca el primer control al abrirse.
 *
 * @param {Object} props
 * @param {boolean} props.open Controla la visibilidad.
 * @param {() => void} props.onClose Se invoca al cerrar.
 * @param {string} props.labelledBy Id del título del modal.
 * @param {string} [props.maxWidth='max-w-md'] Ancho máximo del panel.
 * @param {import('react').ReactNode} props.children Contenido.
 */
export default function Modal({ open, onClose, labelledBy, maxWidth = 'max-w-md', children }) {
    // Referencia al panel del modal para poder enfocar su primer control.
    const panel = useRef(null);

    // Mientras el modal está abierto: Esc lo cierra, se bloquea el scroll de la página y se enfoca el primer control.
    useEffect(() => {
        // Cerrado: no hay nada que configurar.
        if (!open) {
            return undefined;
        }

        // Cierra el modal al presionar Escape.
        const onKey = event => event.key === 'Escape' && onClose();
        // Guarda el estado previo del scroll para restaurarlo al cerrar.
        const overflow = document.body.style.overflow;

        document.body.style.overflow = 'hidden';
        document.addEventListener('keydown', onKey);
        panel.current?.querySelector('button, [href], input, select, textarea')?.focus();

        // Limpieza: restaura el scroll y quita el listener de teclado.
        return () => {
            document.body.style.overflow = overflow;
            document.removeEventListener('keydown', onKey);
        };
    }, [open, onClose]);

    // Se dibuja en `document.body` (portal) para quedar por encima del resto de la interfaz.
    return createPortal(
        <AnimatePresence>
            {/* Solo se renderiza mientras está abierto; AnimatePresence permite animar también la salida. */}
            {open && (
                <div className="fixed inset-0 z-50 flex items-center justify-center p-4">
                    {/* Fondo oscuro: al hacer clic se cierra el modal. */}
                    <m.div
                        className="absolute inset-0 bg-ink/40 backdrop-blur-sm"
                        initial={{ opacity: 0 }}
                        animate={{ opacity: 1 }}
                        exit={{ opacity: 0 }}
                        transition={{ duration: 0.2 }}
                        onClick={onClose}
                        aria-hidden="true"
                    />
                    {/* Panel del diálogo (accesible: role="dialog" y aria-modal). */}
                    <m.div
                        ref={panel}
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby={labelledBy}
                        className={`relative w-full overflow-hidden rounded-[20px] border border-slate-200/80 bg-surface shadow-2xl shadow-ink/20 ${maxWidth}`}
                        initial={{ opacity: 0, scale: 0.92, y: 24 }}
                        animate={{ opacity: 1, scale: 1, y: 0, transition: bouncySpring }}
                        exit={{ opacity: 0, scale: 0.96, y: 12, transition: { duration: 0.15 } }}
                    >
                        {children}
                    </m.div>
                </div>
            )}
        </AnimatePresence>,
        document.body,
    );
}

/**
 * Diálogo de confirmación para acciones destructivas.
 *
 * @param {Object} props
 * @param {boolean} props.open Controla la visibilidad.
 * @param {() => void} props.onClose Cancela y cierra.
 * @param {() => void} props.onConfirm Ejecuta la acción.
 * @param {string} props.title Pregunta principal.
 * @param {import('react').ReactNode} [props.description] Consecuencias de la acción.
 * @param {string} [props.confirmLabel='Eliminar'] Texto del botón de confirmación.
 * @param {boolean} [props.processing=false] Deshabilita los botones mientras se procesa.
 */
export function DialogoConfirmacion({ open, onClose, onConfirm, title, description, confirmLabel = 'Eliminar', processing = false }) {
    // Id único para enlazar el título con el diálogo (accesibilidad).
    const titleId = useId();

    // Conserva el último contenido para que no desaparezca durante la animación de salida.
    const content = useRef({ title, description });
    if (open) {
        content.current = { title, description };
    }

    // Estructura: icono de alerta y texto arriba; botones Cancelar y Confirmar abajo. Mientras `processing` no se puede cerrar.
    return (
        <Modal open={open} onClose={processing ? () => {} : onClose} labelledBy={titleId}>
            <div className="flex gap-4 p-6">
                <m.span
                    className="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-rose-50 text-rose-600 ring-8 ring-rose-50/60"
                    initial={{ scale: 0.4, rotate: -12 }}
                    animate={{ scale: 1, rotate: 0, transition: { ...bouncySpring, delay: 0.08 } }}
                >
                    <TriangleAlert className="size-5" aria-hidden="true" />
                </m.span>
                <div className="min-w-0">
                    <h2 id={titleId} className="text-base font-bold text-ink">
                        {content.current.title}
                    </h2>
                    {content.current.description && <p className="mt-1.5 text-sm leading-6 text-slate-600">{content.current.description}</p>}
                </div>
            </div>
            <div className="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50/70 px-6 py-4 sm:flex-row sm:justify-end">
                <Boton variant="secondary" onClick={onClose} disabled={processing}>
                    Cancelar
                </Boton>
                <Boton variant="dangerSolid" onClick={onConfirm} disabled={processing}>
                    {processing ? 'Eliminando...' : confirmLabel}
                </Boton>
            </div>
        </Modal>
    );
}
