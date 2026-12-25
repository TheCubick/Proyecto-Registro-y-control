{{--
    Avatar circular con las iniciales de una persona.
    - name: nombre completo.   - size: sm | lg.
--}}
@props(['name', 'size' => 'sm'])

@php
    $sizes = [
        'sm' => 'size-8 text-xs',
        'lg' => 'size-16 text-xl',
    ];
@endphp

<span {{ $attributes->class(['inline-flex shrink-0 items-center justify-center rounded-full bg-linear-to-br from-cobalt-100 to-sky-100 font-semibold text-cobalt-700 ring-2 ring-surface', $sizes[$size]]) }} aria-hidden="true">{{ \App\Support\Format::initials($name) }}</span>
