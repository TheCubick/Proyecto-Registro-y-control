{{--
    Contenedor de un campo: etiqueta, control, ayuda y error de la FormRequest.
    Lo usan `campo-texto` y `campo-seleccion`; no hace falta llamarlo directamente.
    - name: nombre del campo (también es el id del control).
    - optional: muestra la marca "Opcional".
    - reactive: los errores vienen de la variable `errors` de Alpine y no de `$errors` (asistente).
--}}
@props(['name', 'label', 'hint' => null, 'optional' => false, 'reactive' => false])

<div>
    <label for="{{ $name }}" class="mb-1.5 flex items-center justify-between text-[13px] font-semibold text-slate-700">
        {{ $label }}
        @if ($optional)
            <span class="text-xs font-normal text-slate-400">Opcional</span>
        @endif
    </label>

    {{ $slot }}

    {{-- Con error se muestra en rojo; si no, el texto de ayuda opcional. --}}
    @if ($reactive)
        <p id="{{ $name }}-error" x-show="errors.{{ $name }}" x-cloak class="mt-1.5 flex items-center gap-1 text-xs font-medium text-rose-600">
            <x-interfaz.icono name="circle-alert" class="size-3.5 shrink-0" />
            <span x-text="errors.{{ $name }}"></span>
        </p>
        @if ($hint)
            <p x-show="!errors.{{ $name }}" class="mt-1.5 text-xs text-slate-400">{{ $hint }}</p>
        @endif
    @elseif ($errors->has($name))
        <p id="{{ $name }}-error" class="mt-1.5 flex items-center gap-1 text-xs font-medium text-rose-600">
            <x-interfaz.icono name="circle-alert" class="size-3.5 shrink-0" />
            {{ $errors->first($name) }}
        </p>
    @elseif ($hint)
        <p class="mt-1.5 text-xs text-slate-400">{{ $hint }}</p>
    @endif
</div>
