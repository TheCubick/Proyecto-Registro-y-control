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

// Nombre que se añade al título de cada pestaña del navegador.
const appName = 'Control de Accesos';

// Arranque de Inertia: conecta las respuestas del servidor (controladores) con las páginas de React.
createInertiaApp({
    // Título de la pestaña: «<título de la página> · Control de Accesos».
    title: title => (title ? `${title} · ${appName}` : appName),
    // Carga diferida: cada página se descarga en su propio chunk solo cuando se visita.
    resolve: name => {
        const pages = import.meta.glob('./Paginas/**/*.jsx');
        return pages[`./Paginas/${name}.jsx`]();
    },
    // Monta la aplicación React dentro del elemento raíz que genera `@inertia` en app.blade.php.
    setup({ el, App, props }) {
        createRoot(el).render(<App {...props} />);
    },
    // Barra de progreso que se muestra al navegar entre páginas (color cobalto del diseño).
    progress: {
        color: '#3d52d5',
    },
});
