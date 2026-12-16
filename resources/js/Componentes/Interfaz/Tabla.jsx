/**
 * Primitivas de tabla: encabezado fijo (sticky), filas que aparecen en cascada
 * y tonos de fila según el estado del registro.
 */
import { m } from 'framer-motion';
import { staggerContainer, staggerItem } from '../../utilidades/movimiento';

/**
 * Tabla con desplazamiento propio: el encabezado queda fijo al desplazarse.
 *
 * @param {Object} props
 * @param {string} [props.className] Clases para `<table>` (p. ej. un ancho mínimo).
 */
export default function Tabla({ className = '', children }) {
    // Contenedor con scroll vertical y horizontal para tablas largas.
    return (
        <div className="max-h-[70vh] overflow-auto">
            <table className={`w-full border-separate border-spacing-0 text-left text-sm ${className}`}>{children}</table>
        </div>
    );
}

/**
 * @typedef {Object} Column
 * @property {string} label Texto del encabezado.
 * @property {import('react').ComponentType} [icon] Icono de lucide-react.
 * @property {'left'|'right'} [align='left'] Alineación.
 */

/**
 * Encabezado fijo de la tabla.
 *
 * @param {Object} props
 * @param {Column[]} props.columns Definición de columnas.
 */
export function EncabezadoTabla({ columns }) {
    // Encabezado fijo (sticky) con una celda por columna; icono y alineación son opcionales.
    return (
        <thead>
            <tr>
                {columns.map(({ label, icon: Icon, align }) => (
                    <th
                        key={label}
                        scope="col"
                        className={`sticky top-0 z-10 border-b border-slate-200 bg-slate-50/95 px-5 py-3 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500 backdrop-blur ${align === 'right' ? 'text-right' : ''}`}
                    >
                        <span className={`inline-flex items-center gap-1.5 ${align === 'right' ? 'justify-end' : ''}`}>
                            {Icon && <Icon className="size-3.5 text-slate-400" aria-hidden="true" />}
                            {label}
                        </span>
                    </th>
                ))}
            </tr>
        </thead>
    );
}

/**
 * Cuerpo de tabla cuyas filas aparecen en cascada.
 *
 * @param {Object} props
 * @param {import('react').ReactNode} props.children Filas (`FilaTabla`).
 */
export function CuerpoTabla({ children }) {
    // Cuerpo animado: cada fila entra con un pequeño retraso respecto a la anterior.
    return (
        <m.tbody variants={staggerContainer(0.035)} initial="hidden" animate="show">
            {children}
        </m.tbody>
    );
}

/**
 * Tonos de fila. El acento lateral se dibuja en la primera celda porque
 * `box-shadow` sobre `<tr>` no es consistente entre navegadores.
 */
// Color de fila según el estado de la visita (con una marca de color en el borde izquierdo).
const ROW_TONES = {
    default: 'bg-surface hover:bg-cobalt-50/40',
    emerald: 'bg-emerald-50/40 hover:bg-emerald-50/80 [&>td:first-child]:shadow-[inset_3px_0_0_var(--color-emerald-500)]',
    slate: 'bg-surface hover:bg-slate-50 [&>td:first-child]:shadow-[inset_3px_0_0_var(--color-slate-300)]',
    rose: 'bg-rose-50/30 hover:bg-rose-50/70 [&>td:first-child]:shadow-[inset_3px_0_0_var(--color-rose-400)]',
};

/**
 * Fila animada con tono opcional según el estado.
 *
 * @param {Object} props
 * @param {keyof ROW_TONES} [props.tone='default'] Tono de la fila.
 */
export function FilaTabla({ tone = 'default', children }) {
    // Fila con animación escalonada y color según `tone`.
    return (
        <m.tr variants={staggerItem} className={`transition-colors [&>td]:border-b [&>td]:border-slate-100 ${ROW_TONES[tone]}`}>
            {children}
        </m.tr>
    );
}

/**
 * Celda de datos.
 *
 * @param {Object} props
 * @param {'left'|'right'} [props.align='left'] Alineación.
 * @param {string} [props.className] Clases adicionales.
 */
export function Celda({ align = 'left', className = '', children, ...props }) {
    // Celda con relleno y alineación configurables.
    return (
        <td className={`px-5 py-3.5 align-middle ${align === 'right' ? 'text-right' : ''} ${className}`} {...props}>
            {children}
        </td>
    );
}
