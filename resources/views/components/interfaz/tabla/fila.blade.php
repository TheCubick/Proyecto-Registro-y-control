{{-- Fila de tabla. - tone: default | emerald | slate | rose (según el estado de la visita). --}}
@props(['tone' => 'default'])

@php
    // El acento lateral se dibuja en la primera celda: `box-shadow` sobre <tr> no es consistente entre navegadores.
    $tones = [
        'default' => 'bg-surface hover:bg-cobalt-50/40',
        'emerald' => 'bg-emerald-50/40 hover:bg-emerald-50/80 [&>td:first-child]:shadow-[inset_3px_0_0_var(--color-emerald-500)]',
        'slate' => 'bg-surface hover:bg-slate-50 [&>td:first-child]:shadow-[inset_3px_0_0_var(--color-slate-300)]',
        'rose' => 'bg-rose-50/30 hover:bg-rose-50/70 [&>td:first-child]:shadow-[inset_3px_0_0_var(--color-rose-400)]',
    ];
@endphp

<tr {{ $attributes->class(['transition-colors [&>td]:border-b [&>td]:border-slate-100', $tones[$tone]]) }}>
    {{ $slot }}
</tr>
