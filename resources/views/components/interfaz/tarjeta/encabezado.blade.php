{{--
    Franja superior de una tarjeta: icono, título y descripción.
    - tone: color del icono.   - slot: elementos a la derecha (insignias, botones).
--}}
@props(['title', 'description' => null, 'icon' => null, 'tone' => 'cobalt'])

<div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
    <div class="flex items-center gap-3">
        @if ($icon)
            <x-interfaz.icono-cuadro :$icon :$tone size="sm" />
        @endif
        <div>
            <h2 class="text-[15px] font-bold text-ink">{{ $title }}</h2>
            @if ($description)
                <p class="mt-0.5 text-xs font-medium text-slate-500">{{ $description }}</p>
            @endif
        </div>
    </div>
    @if ($slot->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2">{{ $slot }}</div>
    @endif
</div>
