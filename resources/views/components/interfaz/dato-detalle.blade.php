{{--
    Par etiqueta/valor para las fichas (`detalle`). Se usa dentro de un <dl>.
    - label: nombre del dato.   - icon: icono opcional.   - slot: valor.
--}}
@props(['label', 'icon' => null])

<div class="flex gap-3">
    @if ($icon)
        <span class="mt-0.5 inline-flex size-8 shrink-0 items-center justify-center rounded-lg bg-slate-50 text-slate-400 ring-1 ring-inset ring-slate-200">
            <x-interfaz.icono :name="$icon" class="size-4" />
        </span>
    @endif
    <div class="min-w-0">
        <dt class="text-xs font-medium uppercase tracking-[0.06em] text-slate-400">{{ $label }}</dt>
        <dd class="mt-1 break-words text-sm font-medium text-ink">{{ $slot }}</dd>
    </div>
</div>
