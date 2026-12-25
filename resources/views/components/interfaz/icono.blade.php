{{--
    Icono de Lucide (paquete blade-lucide-icons). Decorativo: oculto para lectores de pantalla.
    Nombres en https://lucide.dev/icons  →  <x-interfaz.icono name="plus" class="size-4" />
--}}
@props(['name'])

{{ svg("lucide-{$name}", $attributes->get('class', ''), ['aria-hidden' => 'true', ...$attributes->except('class')->getAttributes()]) }}
