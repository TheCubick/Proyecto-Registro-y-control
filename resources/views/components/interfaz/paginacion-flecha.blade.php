{{-- Flecha de la paginación (uso interno de `paginacion`). - arrow: url, label e icon. --}}
@props(['arrow'])

@if ($arrow['url'])
    <a href="{{ $arrow['url'] }}" aria-label="{{ $arrow['label'] }}" {{ $attributes->class('text-slate-500 hover:bg-slate-100 hover:text-ink') }}>
        <x-interfaz.icono :name="$arrow['icon']" class="size-4" />
    </a>
@else
    <span aria-hidden="true" {{ $attributes->class('cursor-not-allowed text-slate-300') }}>
        <x-interfaz.icono :name="$arrow['icon']" class="size-4" />
    </span>
@endif
