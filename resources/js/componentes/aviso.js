/** Milisegundos que permanece visible un aviso. */
const DURATION = 4500;

/**
 * Aviso flotante (éxito o error) que se cierra solo.
 * La cuenta se detiene mientras el cursor está encima.
 */
export default () => ({
    visible: false,
    timer: null,

    // Aparece ya montado para que se vea la transición de entrada.
    init() {
        this.$nextTick(() => {
            this.visible = true;
            this.resume();
        });
    },

    // Inicia o reinicia la cuenta para cerrarse.
    resume() {
        this.timer = setTimeout(() => this.close(), DURATION);
    },

    pause() {
        clearTimeout(this.timer);
    },

    close() {
        this.pause();
        this.visible = false;
    },
});
