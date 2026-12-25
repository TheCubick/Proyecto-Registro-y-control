/**
 * Diálogo de confirmación de borrado.
 *
 * Hay uno por página. `<x-interfaz.boton-eliminar>` lo abre con el evento
 * `confirmar-eliminacion`, que trae la URL del DELETE y el nombre del registro.
 */
export default () => ({
    open: false,
    processing: false,
    url: '',
    name: '',

    // Se conservan `url` y `name` al cerrar para que el texto no cambie durante la animación de salida.
    show({ url, name }) {
        this.url = url;
        this.name = name;
        this.open = true;
    },

    // Mientras se envía el borrado no se puede cerrar.
    close() {
        if (!this.processing) {
            this.open = false;
        }
    },

    // Al volver con «Atrás» el navegador puede restaurar la página tal como quedó: se reinicia.
    reset() {
        this.processing = false;
        this.open = false;
    },
});
