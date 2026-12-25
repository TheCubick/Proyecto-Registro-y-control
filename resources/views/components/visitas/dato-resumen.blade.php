{{-- Dato del resumen de confirmación del asistente. - slot: valor. --}}
@props(['icon', 'label'])

<div class="flex gap-2.5">
    <x-interfaz.icono :name="$icon" class="mt-0.5 size-4 shrink-0 text-slate-400" />
    <div class="min-w-0">
        <dt class="text-xs font-medium text-slate-500">{{ $label }}</dt>
        <dd class="mt-0.5 break-words font-semibold text-ink">{{ $slot }}</dd>
    </div>
</div>
