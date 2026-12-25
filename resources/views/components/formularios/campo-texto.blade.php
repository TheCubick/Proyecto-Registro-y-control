{{--
    Campo de texto completo (etiqueta + input + ayuda o error).
    - name, label, icon.   - value: valor actual (en edición).   - hint, optional.
    - reactive: solo para el asistente de visitas.
    Los demás atributos (type, placeholder, required, autocomplete...) pasan al <input>.
--}}
@props(['name', 'label', 'icon' => null, 'value' => null, 'hint' => null, 'optional' => false, 'reactive' => false])

@php
    // Tras un error de validación se recupera lo escrito con old(); una contraseña nunca se vuelve a mostrar.
    $current = $attributes->get('type') === 'password' ? null : old($name, $value);
@endphp

<x-formularios.campo :$name :$label :$hint :$optional :$reactive>
    <x-formularios.control tag="input" :$name :$icon :$reactive :value="$reactive ? null : $current" {{ $attributes->merge(['type' => 'text']) }} />
</x-formularios.campo>
