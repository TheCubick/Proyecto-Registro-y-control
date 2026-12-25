{{-- Encabezado de cada paso del asistente. --}}
@props(['title', 'text'])

<div class="text-center">
    <h2 class="text-[17px] font-bold text-ink">{{ $title }}</h2>
    <p class="mt-1 text-sm text-slate-600">{{ $text }}</p>
</div>
