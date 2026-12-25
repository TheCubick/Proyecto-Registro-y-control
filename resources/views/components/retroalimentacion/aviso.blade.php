{{--
    Aviso flotante que se cierra solo; se pausa con el cursor encima.
    Lógica en resources/js/componentes/aviso.js.
    - tone: success | error.   - title: encabezado.   - slot: detalle.
--}}
@props(['title', 'tone' => 'success'])

@php
    $styles = [
        'success' => ['icon' => 'circle-check', 'class' => 'border-emerald-600/25 bg-emerald-50 text-emerald-700'],
        'error' => ['icon' => 'circle-alert', 'class' => 'border-rose-600/25 bg-rose-50 text-rose-700'],
    ][$tone];
@endphp

<div
    x-data="aviso"
    x-show="visible"
    x-cloak
    x-transition:enter="transition duration-300 ease-out"
    x-transition:enter-start="-translate-y-4 opacity-0"
    x-transition:enter-end="translate-y-0 opacity-100"
    x-transition:leave="transition duration-200 ease-in"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="translate-x-4 opacity-0"
    x-on:mouseenter="pause()"
    x-on:mouseleave="resume()"
    role="{{ $tone === 'error' ? 'alert' : 'status' }}"
    class="pointer-events-auto flex w-full max-w-sm items-start gap-3 rounded-2xl border p-4 text-sm shadow-xl shadow-slate-950/10 {{ $styles['class'] }}"
>
    <x-interfaz.icono :name="$styles['icon']" class="mt-0.5 size-4.5 shrink-0" />
    <div class="min-w-0 flex-1">
        <p class="font-semibold">{{ $title }}</p>
        <p class="mt-0.5">{{ $slot }}</p>
    </div>
    <button type="button" x-on:click="close()" aria-label="Cerrar aviso" class="-m-1 rounded-lg p-1 opacity-70 transition hover:opacity-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-current">
        <x-interfaz.icono name="x" class="size-4" />
    </button>
</div>
