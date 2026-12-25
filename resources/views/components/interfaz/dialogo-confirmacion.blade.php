{{--
    Diálogo que confirma un borrado y envía el DELETE. Va una vez por página y lo abren los
    `<x-interfaz.boton-eliminar>`. Lógica en resources/js/componentes/dialogoConfirmacion.js.
    - slot `title`: pregunta principal.   - slot: consecuencias de la acción.
    Dentro de ambos se puede usar <span x-text="name"></span> para el nombre del registro.
--}}
@props(['title'])

<div x-data="dialogoConfirmacion" x-on:confirmar-eliminacion.window="show($event.detail)" x-on:pageshow.window="reset()">
    <x-interfaz.modal labelled-by="titulo-confirmacion">
        {{-- Icono de alerta y texto. --}}
        <div class="flex gap-4 p-6">
            <span class="inline-flex size-11 shrink-0 animate-icono items-center justify-center rounded-full bg-rose-50 text-rose-600 ring-8 ring-rose-50/60">
                <x-interfaz.icono name="triangle-alert" class="size-5" />
            </span>
            <div class="min-w-0">
                <h2 id="titulo-confirmacion" class="text-base font-bold text-ink">{{ $title }}</h2>
                <p class="mt-1.5 text-sm leading-6 text-slate-600">{{ $slot }}</p>
            </div>
        </div>

        {{-- Los formularios HTML solo envían GET y POST: @method agrega el campo oculto que Laravel lee como DELETE. --}}
        <form
            method="POST"
            x-bind:action="url"
            x-on:submit="processing = true"
            class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50/70 px-6 py-4 sm:flex-row sm:justify-end"
        >
            @csrf
            @method('DELETE')
            <x-interfaz.boton variant="secondary" x-on:click="close()" x-bind:disabled="processing">Cancelar</x-interfaz.boton>
            <x-interfaz.boton type="submit" variant="dangerSolid" x-bind:disabled="processing">
                <span x-text="processing ? 'Eliminando...' : 'Eliminar'">Eliminar</span>
            </x-interfaz.boton>
        </form>
    </x-interfaz.modal>
</div>
