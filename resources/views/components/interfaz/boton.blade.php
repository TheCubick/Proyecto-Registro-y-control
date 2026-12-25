{{--
    Botón del sistema Cobalt Flow. Con `href` genera un enlace <a> con la misma apariencia.
    - variant: primary | secondary | danger | dangerSolid | ghost | light | outlineLight.
    - size: sm | md | lg.   - icon / icon-right: nombre del icono de Lucide.
    - type: button | submit (solo si no hay `href`).
--}}
@props(['href' => null, 'variant' => 'primary', 'size' => 'md', 'icon' => null, 'iconRight' => null, 'type' => 'button'])

@php
    // Estilos comunes, incluida la micro-interacción: se eleva con el cursor y se comprime al presionar.
    $base = 'inline-flex items-center justify-center whitespace-nowrap rounded-[10px] font-semibold transition duration-150 hover:-translate-y-px active:translate-y-0 active:scale-97 focus-visible:outline-none focus-visible:ring-4 disabled:pointer-events-none disabled:opacity-60';

    $variants = [
        'primary' => 'bg-cobalt-600 text-white shadow-md shadow-cobalt-600/20 hover:bg-cobalt-700 hover:shadow-lg hover:shadow-cobalt-600/25 focus-visible:ring-cobalt-600/30',
        'secondary' => 'border border-slate-300 bg-surface text-cobalt-700 shadow-sm shadow-slate-900/5 hover:border-slate-400 hover:bg-slate-50 focus-visible:ring-cobalt-600/20',
        'danger' => 'border border-rose-200 bg-surface text-rose-600 hover:border-rose-300 hover:bg-rose-50 focus-visible:ring-rose-500/20',
        'dangerSolid' => 'bg-rose-600 text-white shadow-md shadow-rose-600/20 hover:bg-rose-700 focus-visible:ring-rose-500/30',
        'ghost' => 'text-slate-600 hover:bg-slate-100 hover:text-ink focus-visible:ring-cobalt-600/20',
        'light' => 'bg-surface text-cobalt-700 shadow-md shadow-cobalt-900/10 hover:bg-cobalt-50 focus-visible:ring-white/40',
        'outlineLight' => 'border border-white/30 bg-white/10 text-white backdrop-blur-sm hover:bg-white/20 focus-visible:ring-white/40',
    ];

    $sizes = [
        'sm' => 'h-8 gap-1.5 px-3 text-xs [&>svg]:size-3.5',
        'md' => 'h-10 gap-2 px-4 text-sm [&>svg]:size-4',
        'lg' => 'h-11 gap-2 px-5 text-sm [&>svg]:size-4',
    ];

    // Con `href` es un enlace; sin él, un botón nativo.
    $tag = $href ? 'a' : 'button';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @else type="{{ $type }}" @endif {{ $attributes->class([$base, $variants[$variant], $sizes[$size]]) }}>
    @if ($icon)
        <x-interfaz.icono :name="$icon" />
    @endif
    {{ $slot }}
    @if ($iconRight)
        <x-interfaz.icono :name="$iconRight" />
    @endif
</{{ $tag }}>
