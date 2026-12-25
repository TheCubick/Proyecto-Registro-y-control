{{--
    Ventana modal accesible. Se usa dentro de un `x-data` que defina `open` y `close()`.
    Se cierra con Esc o al hacer clic en el fondo; `x-trap` mantiene el foco dentro,
    bloquea el scroll de la página y devuelve el foco al cerrar.
    - labelled-by: id del título.   - max-width: ancho máximo del panel.
--}}
@props(['labelledBy', 'maxWidth' => 'max-w-md'])

{{-- Se dibuja al final de <body> para quedar por encima del resto de la interfaz. --}}
<template x-teleport="body">
    <div x-show="open" x-on:keydown.escape.window="close()" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        {{-- Fondo oscuro: al hacer clic se cierra el modal. --}}
        <div
            x-show="open"
            x-transition.opacity.duration.200ms
            x-on:click="close()"
            class="absolute inset-0 bg-slate-950/50 backdrop-blur-sm"
            aria-hidden="true"
        ></div>

        {{-- Panel del diálogo: entra con un rebote ligero. --}}
        <div
            x-show="open"
            x-trap.inert.noscroll="open"
            x-transition:enter="transition duration-300 ease-rebote"
            x-transition:enter-start="translate-y-6 scale-92 opacity-0"
            x-transition:enter-end="translate-y-0 scale-100 opacity-100"
            x-transition:leave="transition duration-150 ease-in"
            x-transition:leave-start="translate-y-0 scale-100 opacity-100"
            x-transition:leave-end="translate-y-3 scale-96 opacity-0"
            role="dialog"
            aria-modal="true"
            aria-labelledby="{{ $labelledBy }}"
            class="relative w-full overflow-hidden rounded-[20px] border border-slate-200/80 bg-surface shadow-2xl shadow-slate-950/20 {{ $maxWidth }}"
        >
            {{ $slot }}
        </div>
    </div>
</template>
