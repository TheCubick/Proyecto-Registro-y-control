{{--
    Control nativo (<input> o <select>) con icono y estilos de validación (uso interno).
    El estilo de error depende de `aria-invalid`, así funciona igual si lo pone Blade o Alpine.
    - tag: input | select.   - reactive: enlaza el valor y el error con Alpine (`form` y `errors`).
--}}
@props(['tag', 'name', 'icon' => null, 'reactive' => false])

@php
    // Base, estado válido y estado con error.
    $control = 'h-10.5 w-full rounded-[10px] border border-slate-300 bg-surface text-sm text-ink transition placeholder:text-slate-400 hover:border-slate-400 focus:border-cobalt-600 focus:outline-none focus:ring-4 focus:ring-cobalt-600/20 aria-invalid:border-rose-300 aria-invalid:bg-rose-50/40 aria-invalid:focus:border-rose-500 aria-invalid:focus:ring-rose-500/20';

    // Espacio para el icono (izquierda) y para la flecha del select (derecha).
    $padding = ($icon ? 'pl-10 ' : 'pl-3.5 ').($tag === 'select' ? 'appearance-none pr-10' : 'pr-3.5');

    // Atributos que enlazan el error con el control para lectores de pantalla.
    $validation = match (true) {
        $reactive => [
            'x-model' => "form.{$name}",
            'x-on:input' => "clearError('{$name}')",
            'x-bind:aria-invalid' => "errors.{$name} ? 'true' : null",
            'x-bind:aria-describedby' => "errors.{$name} ? '{$name}-error' : null",
        ],
        $errors->has($name) => ['aria-invalid' => 'true', 'aria-describedby' => "{$name}-error"],
        default => [],
    };
@endphp

<div class="group relative">
    @if ($icon)
        <x-interfaz.icono :name="$icon" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-slate-400 transition-colors group-focus-within:text-cobalt-600 group-has-aria-invalid:text-rose-400" />
    @endif

    @if ($tag === 'select')
        <select id="{{ $name }}" name="{{ $name }}" {{ $attributes->merge($validation)->class([$control, $padding]) }}>
            {{ $slot }}
        </select>
        <x-interfaz.icono name="chevron-down" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-slate-400" />
    @else
        <input id="{{ $name }}" name="{{ $name }}" {{ $attributes->merge($validation)->class([$control, $padding]) }} />
    @endif
</div>
