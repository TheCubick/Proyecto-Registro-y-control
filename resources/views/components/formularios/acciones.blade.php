{{--
    Pie del formulario: "Cancelar" y "Guardar" / "Actualizar". Va dentro de `contenedor`,
    que define la variable `processing` de Alpine.
    - cancel-href: ruta a la que regresa "Cancelar".   - editing: cambia el texto a "Actualizar".
--}}
@props(['cancelHref', 'editing' => false])

<div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-between">
    <x-interfaz.boton :href="$cancelHref" variant="secondary" icon="arrow-left">Cancelar</x-interfaz.boton>
    <x-formularios.boton-enviar icon="save" processing-text="Guardando...">{{ $editing ? 'Actualizar' : 'Guardar' }}</x-formularios.boton-enviar>
</div>
