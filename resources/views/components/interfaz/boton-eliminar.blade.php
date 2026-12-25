{{--
    Botón "Eliminar" de los listados: no borra, abre el diálogo de confirmación de la página
    (`<x-interfaz.dialogo-confirmacion>`) con el evento `confirmar-eliminacion`.
    - url: ruta DELETE del registro.   - name: nombre que se muestra en el diálogo.
--}}
@props(['url', 'name'])

<x-interfaz.boton
    variant="danger"
    size="sm"
    icon="trash-2"
    x-data
    x-on:click="$dispatch('confirmar-eliminacion', { url: {{ Js::from($url) }}, name: {{ Js::from($name) }} })"
>
    Eliminar
</x-interfaz.boton>
