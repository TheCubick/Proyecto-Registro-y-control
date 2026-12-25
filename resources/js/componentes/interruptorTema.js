/**
 * Alterna entre modo claro y oscuro.
 *
 * El tema se aplica con la clase `dark` en <html> (la define app.css) y se guarda en
 * localStorage con la clave `tema`. El script de `disenos/app.blade.php` la aplica antes de pintar.
 */
export default () => ({
    // Estado inicial: la clase que ya puso el script de la plantilla.
    dark: document.documentElement.classList.contains('dark'),

    // Cambia el tema, actualiza <html> y recuerda la elección.
    toggle() {
        this.dark = !this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        localStorage.setItem('tema', this.dark ? 'oscuro' : 'claro');
    },
});
