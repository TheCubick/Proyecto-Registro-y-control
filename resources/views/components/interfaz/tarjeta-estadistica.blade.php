{{--
    Tarjeta de indicador (KPI): valor numérico destacado con etiqueta e icono.
    - hint: aclaración breve.   - tone: cobalt | emerald | slate | amber | rose.
--}}
@props(['label', 'value', 'icon', 'hint' => null, 'tone' => 'cobalt'])

@php
    // Degradado de la barra superior según el tono.
    $accents = [
        'cobalt' => 'from-cobalt-500 to-cobalt-300',
        'emerald' => 'from-emerald-500 to-emerald-300',
        'slate' => 'from-slate-400 to-slate-200',
        'amber' => 'from-amber-500 to-amber-300',
        'rose' => 'from-rose-500 to-rose-300',
    ];
@endphp

<x-interfaz.tarjeta class="relative overflow-hidden p-5">
    <span class="absolute inset-x-0 top-0 h-1 bg-linear-to-r {{ $accents[$tone] }}" aria-hidden="true"></span>
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-sm font-medium text-slate-600">{{ $label }}</p>
            <p class="mt-2 text-3xl font-bold tracking-tight text-ink tabular-nums">{{ $value }}</p>
            @if ($hint)
                <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
            @endif
        </div>
        <x-interfaz.icono-cuadro :$icon :$tone />
    </div>
</x-interfaz.tarjeta>
