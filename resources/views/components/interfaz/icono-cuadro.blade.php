{{--
    Mosaico cuadrado con un icono sobre un fondo de color suave; identifica cada módulo.
    - tone: cobalt | violet | sky | emerald | amber | rose | slate.   - size: sm | md | lg.
--}}
@props(['icon', 'tone' => 'cobalt', 'size' => 'md'])

@php
    // Las clases van escritas completas: Tailwind no detecta nombres armados con variables.
    $tones = [
        'cobalt' => 'bg-cobalt-50 text-cobalt-600 ring-cobalt-600/10',
        'violet' => 'bg-violet-50 text-violet-600 ring-violet-600/10',
        'sky' => 'bg-sky-50 text-sky-600 ring-sky-600/10',
        'emerald' => 'bg-emerald-50 text-emerald-600 ring-emerald-600/10',
        'amber' => 'bg-amber-50 text-amber-600 ring-amber-600/10',
        'rose' => 'bg-rose-50 text-rose-600 ring-rose-600/10',
        'slate' => 'bg-slate-100 text-slate-500 ring-slate-500/10',
    ];

    $sizes = [
        'sm' => 'size-8 rounded-lg [&>svg]:size-4',
        'md' => 'size-10 rounded-xl [&>svg]:size-5',
        'lg' => 'size-12 rounded-2xl [&>svg]:size-6',
    ];
@endphp

<span {{ $attributes->class(['inline-flex shrink-0 items-center justify-center ring-1 ring-inset', $tones[$tone], $sizes[$size]]) }}>
    <x-interfaz.icono :name="$icon" />
</span>
