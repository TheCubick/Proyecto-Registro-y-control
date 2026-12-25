/**
 * Punto de entrada del frontend.
 *
 * Las páginas las genera Blade en el servidor; aquí solo se arranca Alpine.js, que
 * añade la interactividad (tema, avisos, diálogos y el asistente de visitas).
 * Cada `Alpine.data('nombre', ...)` se usa en las vistas con `x-data="nombre"`.
 */
import Alpine from 'alpinejs';
import focus from '@alpinejs/focus';
import asistenteVisita from './componentes/asistenteVisita';
import aviso from './componentes/aviso';
import dialogoConfirmacion from './componentes/dialogoConfirmacion';
import interruptorTema from './componentes/interruptorTema';

// Plugin oficial que mantiene el foco dentro de los modales (`x-trap`).
Alpine.plugin(focus);

// Componentes disponibles en las vistas Blade.
Alpine.data('asistenteVisita', asistenteVisita);
Alpine.data('aviso', aviso);
Alpine.data('dialogoConfirmacion', dialogoConfirmacion);
Alpine.data('interruptorTema', interruptorTema);

// Accesible desde la consola del navegador para depurar.
window.Alpine = Alpine;

Alpine.start();
