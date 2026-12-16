/**
 * Botón para alternar entre modo claro y oscuro.
 *
 * El tema se aplica con la clase `dark` en <html> (la define app.css) y se guarda en
 * localStorage con la clave `tema`. El script de app.blade.php la aplica antes de pintar.
 */
import { useState } from 'react';
import { Moon, Sun } from 'lucide-react';

export default function InterruptorTema({ className = '' }) {
    // Estado inicial: lee la clase que ya puso el script de app.blade.php.
    const [oscuro, setOscuro] = useState(() => document.documentElement.classList.contains('dark'));

    // Cambia el tema, actualiza <html> y recuerda la elección.
    function alternar() {
        const siguiente = !oscuro;
        document.documentElement.classList.toggle('dark', siguiente);
        localStorage.setItem('tema', siguiente ? 'oscuro' : 'claro');
        setOscuro(siguiente);
    }

    return (
        <button
            type="button"
            onClick={alternar}
            aria-label={oscuro ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro'}
            title={oscuro ? 'Modo claro' : 'Modo oscuro'}
            className={`inline-flex size-9 items-center justify-center rounded-[10px] border border-slate-200 bg-surface text-slate-600 transition hover:bg-slate-100 hover:text-ink focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-cobalt-600/20 ${className}`}
        >
            {/* Muestra el icono de la acción que ocurrirá al pulsar. */}
            {oscuro ? <Sun className="size-4.5" aria-hidden="true" /> : <Moon className="size-4.5" aria-hidden="true" />}
        </button>
    );
}
