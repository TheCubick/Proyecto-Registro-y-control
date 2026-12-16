/**
 * Punto de entrada del frontend.
 *
 * Inicializa la aplicación de Inertia.js con React: resuelve cada página a partir
 * del nombre que envía el controlador (por ejemplo `Inertia::render('Visitas/Indice')`
 * → `./Paginas/Visitas/Indice.jsx`) y la monta en el elemento raíz de `app.blade.php`.
 */
import './bootstrap';
import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';

const appName = 'Control de Accesos';

createInertiaApp({
    title: title => (title ? `${title} · ${appName}` : appName),
    // Carga diferida: cada página se descarga en su propio chunk solo cuando se visita.
    resolve: name => {
        const pages = import.meta.glob('./Paginas/**/*.jsx');
        return pages[`./Paginas/${name}.jsx`]();
    },
    setup({ el, App, props }) {
        createRoot(el).render(<App {...props} />);
    },
    progress: {
        color: '#3d52d5',
    },
});
