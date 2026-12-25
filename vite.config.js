import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            // Recarga el navegador al guardar una vista Blade o una ruta.
            refresh: true,
        }),
        tailwindcss(),
    ],
});
