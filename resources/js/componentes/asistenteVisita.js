/**
 * Asistente de registro de visitas en 4 pasos:
 * 1. Visitante · 2. Destino · 3. Gafete y entrada · 4. Confirmación.
 *
 * Es un formulario HTML normal (`POST /visitas`): Alpine solo muestra un paso a la vez y
 * comprueba los campos vacíos. La validación real sigue en `StoreVisitRequest`; si el servidor
 * devuelve errores, el asistente abre el primer paso que tenga un campo inválido.
 */

/** Campos que contiene cada paso. */
const STEPS = [
    ['visitor_id'],
    ['department_id', 'reason', 'user_id'],
    ['badge_number', 'entry_time', 'exit_time', 'status'],
    [],
];

/** Campos obligatorios según `StoreVisitRequest`. */
const REQUIRED = ['visitor_id', 'department_id', 'user_id', 'reason', 'entry_time'];

// Mismo formato que `App\Support\Format::dateTime()` ("19 oct 2026, 10:30 a.m.").
const dateTimeFormatter = new Intl.DateTimeFormat('es-MX', { dateStyle: 'medium', timeStyle: 'short' });

/**
 * @param {Object} config
 * @param {Record<string, string>} config.form Valores iniciales (los anteriores si hubo errores).
 * @param {Record<string, string>} config.errors Errores de validación del servidor, uno por campo.
 */
export default ({ form, errors }) => ({
    step: 0,
    // Dirección de la animación: 1 adelante, -1 atrás, 0 sin animación (carga inicial).
    direction: 0,
    processing: false,
    form,
    errors: { ...errors },

    // Con errores del servidor se abre el primer paso afectado.
    init() {
        this.step = Math.max(STEPS.findIndex((_, index) => this.hasErrors(index)), 0);
    },

    get isLast() {
        return this.step === STEPS.length - 1;
    },

    hasErrors(index) {
        return STEPS[index].some(field => this.errors[field]);
    },

    // Estado visual de cada paso en el indicador.
    stateOf(index) {
        if (this.hasErrors(index)) {
            return 'error';
        }

        return index < this.step ? 'done' : index === this.step ? 'active' : 'pending';
    },

    // Al corregir un campo desaparece su error.
    clearError(field) {
        delete this.errors[field];
    },

    // Marca los obligatorios vacíos del paso actual; devuelve true si se puede avanzar.
    validateStep() {
        const missing = STEPS[this.step].filter(field => REQUIRED.includes(field) && !String(this.form[field] ?? '').trim());
        missing.forEach(field => (this.errors[field] = 'Este campo es obligatorio.'));

        return missing.length === 0;
    },

    // Avanzar valida el paso actual; retroceder no.
    next() {
        if (this.validateStep()) {
            this.direction = 1;
            this.step++;
        }
    },

    back() {
        this.direction = -1;
        this.step--;
    },

    // Antes del último paso, Enter o «Siguiente» avanzan; en el último se envía el formulario.
    submit(event) {
        if (!this.isLast) {
            event.preventDefault();
            this.next();
            return;
        }

        this.processing = true;
    },

    // Datos (`data-*`) de la opción elegida en un select, para el resumen final.
    selected(field) {
        const value = CSS.escape(this.form[field] ?? '');
        return this.$root.querySelector(`#${field} option[value="${value}"]`)?.dataset ?? {};
    },

    // Fecha de entrada legible para el resumen.
    get entryTime() {
        const date = new Date(this.form.entry_time);
        return Number.isNaN(date.getTime()) ? '—' : dateTimeFormatter.format(date);
    },
});
