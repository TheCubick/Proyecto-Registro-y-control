{{--
    Insignia (badge) para estados, etiquetas y avisos.
    - tone: emerald | slate | amber | rose | cobalt | sky | violet.
    - icon: icono de Lucide.   - dot: punto de color en lugar de icono.   - pulse: anima el punto.
--}}
@props(['tone' => 'slate', 'icon' => null, 'dot' => false, 'pulse' => false])

@php
    // Fondo, texto y anillo según el tono.
    $tones = [
        'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
        'slate' => 'bg-slate-100 text-slate-600 ring-slate-500/20',
        'amber' => 'bg-amber-50 text-amber-700 ring-amber-600/25',
        'rose' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
        'cobalt' => 'bg-cobalt-50 text-cobalt-700 ring-cobalt-600/20',
        'sky' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        'violet' => 'bg-violet-50 text-violet-700 ring-violet-600/20',
    ];

    // Color del punto de estado.
    $dots = [
        'emerald' => 'bg-emerald-500',
        'slate' => 'bg-slate-400',
        'amber' => 'bg-amber-500',
        'rose' => 'bg-rose-500',
        'cobalt' => 'bg-cobalt-500',
        'sky' => 'bg-sky-500',
        'violet' => 'bg-violet-500',
    ];
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset', $tones[$tone]]) }}>
    @if ($dot)
        <span class="relative flex size-1.5">
            @if ($pulse)
                <span class="absolute inline-flex size-full animate-ping rounded-full opacity-60 {{ $dots[$tone] }}"></span>
            @endif
            <span class="relative inline-flex size-1.5 rounded-full {{ $dots[$tone] }}"></span>
        </span>
    @elseif ($icon)
        <x-interfaz.icono :name="$icon" class="size-3.5" />
    @endif
    {{ $slot }}
</span>
