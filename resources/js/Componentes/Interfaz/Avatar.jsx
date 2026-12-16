/**
 * Avatar circular con las iniciales de una persona.
 */
import { initials } from '../../utilidades/formato';

const SIZES = {
    sm: 'size-8 text-xs',
    lg: 'size-16 text-xl',
};

/**
 * @param {Object} props
 * @param {string} props.name Nombre completo de la persona.
 * @param {keyof SIZES} [props.size='sm'] Tamaño del avatar.
 */
export default function Avatar({ name, size = 'sm' }) {
    // Círculo con las iniciales del nombre (decorativo para lectores de pantalla).
    return (
        <span className={`inline-flex shrink-0 items-center justify-center rounded-full bg-linear-to-br from-cobalt-100 to-sky-100 font-semibold text-cobalt-700 ring-2 ring-surface ${SIZES[size]}`} aria-hidden="true">
            {initials(name)}
        </span>
    );
}
