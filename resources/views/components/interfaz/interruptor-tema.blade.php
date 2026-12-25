{{-- Botón sol/luna para alternar el modo oscuro. Lógica en resources/js/componentes/interruptorTema.js. --}}
<button
    type="button"
    x-data="interruptorTema"
    x-on:click="toggle()"
    x-bind:aria-label="dark ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro'"
    x-bind:title="dark ? 'Modo claro' : 'Modo oscuro'"
    aria-label="Cambiar tema"
    class="inline-flex size-9 items-center justify-center rounded-[10px] border border-slate-200 bg-surface text-slate-600 transition hover:bg-slate-100 hover:text-ink focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-cobalt-600/20"
>
    {{-- Muestra el icono de la acción que ocurrirá al pulsar; lo decide el CSS para que no parpadee. --}}
    <x-interfaz.icono name="moon" class="size-4.5 dark:hidden" />
    <x-interfaz.icono name="sun" class="hidden size-4.5 dark:block" />
</button>
