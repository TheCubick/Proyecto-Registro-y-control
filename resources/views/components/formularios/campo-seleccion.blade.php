{{--
    Selector completo (etiqueta + <select> + ayuda o error).
    - name, label, icon.   - value: valor actual (en edición).
    - options: arreglo valor => texto; si no se pasa, se usan los <option> del slot.
    - placeholder: primera opción vacía.   - reactive: solo para el asistente de visitas.
--}}
@props(['name', 'label', 'icon' => null, 'value' => null, 'options' => null, 'placeholder' => null, 'hint' => null, 'optional' => false, 'reactive' => false])

<x-formularios.campo :$name :$label :$hint :$optional :$reactive>
    <x-formularios.control tag="select" :$name :$icon :$reactive {{ $attributes }}>
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @if ($options !== null)
            {{-- Queda marcada la opción enviada antes del error o, si no la hay, la guardada. --}}
            @foreach ($options as $key => $text)
                <option value="{{ $key }}" @selected((string) $key === (string) old($name, $value))>{{ $text }}</option>
            @endforeach
        @else
            {{ $slot }}
        @endif
    </x-formularios.control>
</x-formularios.campo>
