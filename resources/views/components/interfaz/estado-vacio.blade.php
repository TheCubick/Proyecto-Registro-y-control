{{--
    Estado vacío: se muestra cuando un listado no tiene registros e invita a crear el primero.
    - slot: botón de la acción sugerida.
--}}
@props(['icon', 'title', 'description' => null])

<div class="flex flex-col items-center px-6 py-16 text-center">
    <div class="relative animate-icono">
        <span class="absolute inset-0 -m-3 rounded-[28px] bg-cobalt-100/50 blur-md" aria-hidden="true"></span>
        <span class="relative inline-flex size-20 items-center justify-center rounded-3xl border border-cobalt-100 bg-linear-to-br from-surface to-cobalt-50 text-cobalt-600 shadow-lg shadow-cobalt-600/10">
            <x-interfaz.icono :name="$icon" class="size-9" stroke-width="1.75" />
        </span>
    </div>
    <h3 class="mt-6 text-lg font-bold text-ink">{{ $title }}</h3>
    @if ($description)
        <p class="mx-auto mt-1.5 max-w-sm text-sm leading-6 text-slate-600">{{ $description }}</p>
    @endif
    @if ($slot->isNotEmpty())
        <div class="mt-6 flex justify-center">{{ $slot }}</div>
    @endif
</div>
