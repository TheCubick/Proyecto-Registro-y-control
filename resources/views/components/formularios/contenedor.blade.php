{{--
    Formulario estándar de alta y edición: panel con banner + <form>.
    - action: ruta de destino.   - method: POST (alta) o PUT (edición).
    - title, subtitle, icon, max-width: ver `panel`.   - slot: campos y acciones.
--}}
@props(['action', 'title', 'icon', 'method' => 'POST', 'subtitle' => null, 'maxWidth' => 'max-w-xl'])

<x-formularios.panel :$title :$icon :$subtitle :$maxWidth>
    {{--
        `processing` bloquea el botón al enviar para evitar registros duplicados. `pageshow` lo
        reinicia si se vuelve con «Atrás», porque el navegador puede restaurar la página bloqueada.
    --}}
    <form
        method="POST"
        action="{{ $action }}"
        x-data="{ processing: false }"
        x-on:submit="processing = true"
        x-on:pageshow.window="processing = false"
        class="space-y-6 p-6 sm:p-8"
    >
        @csrf
        {{-- HTML solo envía GET y POST; para PUT, Laravel lee este campo oculto. --}}
        @if ($method !== 'POST')
            @method($method)
        @endif
        {{ $slot }}
    </form>
</x-formularios.panel>
