{{--
    Paginación para resultados de `paginate()`.
    - paginator: paginador que envía el controlador.   - noun: sustantivo en plural ("visitas").
--}}
@props(['paginator', 'noun'])

@php
    $page = 'inline-flex size-8 items-center justify-center rounded-lg text-sm font-medium transition focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-cobalt-600/20';

    // Flechas de anterior y siguiente; sin URL (primera o última página) se dibujan deshabilitadas.
    $previous = ['url' => $paginator->previousPageUrl(), 'label' => 'Página anterior', 'icon' => 'chevron-left'];
    $next = ['url' => $paginator->nextPageUrl(), 'label' => 'Página siguiente', 'icon' => 'chevron-right'];
@endphp

<div class="flex flex-col items-center justify-between gap-3 border-t border-slate-100 px-5 py-3.5 sm:flex-row">
    {{-- Resumen «Mostrando X–Y de Z». --}}
    <p class="text-xs text-slate-500">
        Mostrando <span class="font-semibold text-slate-700">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span> de
        <span class="font-semibold text-slate-700">{{ $paginator->total() }}</span> {{ $noun }}
    </p>

    {{-- Los botones solo aparecen cuando hay más de una página. --}}
    @if ($paginator->hasPages())
        <nav class="flex items-center gap-1" aria-label="Paginación">
            <x-interfaz.paginacion-flecha :arrow="$previous" :class="$page" />

            {{-- Laravel incluye «anterior» y «siguiente» en la colección; se quitan porque ya hay flechas. --}}
            @foreach ($paginator->linkCollection()->slice(1, -1) as $link)
                @if ($link['active'])
                    <span aria-current="page" class="{{ $page }} bg-cobalt-600 text-white shadow-sm shadow-cobalt-600/25">{{ $link['label'] }}</span>
                @elseif ($link['url'])
                    <a href="{{ $link['url'] }}" class="{{ $page }} text-slate-600 hover:bg-slate-100">{{ $link['label'] }}</a>
                @else
                    {{-- Hueco entre páginas lejanas. --}}
                    <span class="{{ $page }} text-slate-400">…</span>
                @endif
            @endforeach

            <x-interfaz.paginacion-flecha :arrow="$next" :class="$page" />
        </nav>
    @endif
</div>
