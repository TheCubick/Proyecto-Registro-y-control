{{--
    Encabezado estándar de página: icono del módulo, antetítulo, título, descripción y acciones.
    - tone: color del módulo.   - slot: botones alineados a la derecha.
--}}
@props(['title', 'eyebrow' => null, 'description' => null, 'icon' => null, 'tone' => 'cobalt'])

<header class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
    <div class="flex items-start gap-4">
        @if ($icon)
            <x-interfaz.icono-cuadro :$icon :$tone size="lg" class="max-sm:hidden" />
        @endif
        <div>
            @if ($eyebrow)
                <p class="mb-1 text-xs font-semibold uppercase tracking-[0.16em] text-cobalt-600">{{ $eyebrow }}</p>
            @endif
            <h1 class="text-2xl font-bold tracking-tight text-ink sm:text-3xl">{{ $title }}</h1>
            @if ($description)
                <p class="mt-1.5 max-w-2xl text-sm leading-6 text-slate-600">{{ $description }}</p>
            @endif
        </div>
    </div>
    {{-- Acciones principales (por ejemplo, "Nuevo registro"). --}}
    @if ($slot->isNotEmpty())
        <div class="flex flex-wrap gap-2">{{ $slot }}</div>
    @endif
</header>
