{{--
    Tarjeta con banner cobalto (icono, título y subtítulo). La usan los formularios y el asistente.
    - max-width: ancho máximo de la tarjeta.   - slot: contenido bajo el banner.
--}}
@props(['title', 'icon', 'subtitle' => null, 'maxWidth' => 'max-w-xl'])

<section {{ $attributes->class(['mx-auto w-full animate-panel overflow-hidden rounded-[20px] border border-slate-200/80 bg-surface shadow-xl shadow-ink/5', $maxWidth]) }}>
    {{-- Banner superior con adornos de fondo. --}}
    <div class="relative overflow-hidden bg-cobalt-600 px-6 py-7 text-center text-white">
        <div class="pointer-events-none absolute -right-10 -top-16 size-48 rounded-full bg-white/10 blur-2xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-20 -left-10 size-48 rounded-full bg-cobalt-400/40 blur-2xl" aria-hidden="true"></div>
        <span class="relative mx-auto mb-3 inline-flex size-11 animate-icono items-center justify-center rounded-xl bg-white/15 ring-1 ring-inset ring-white/25">
            <x-interfaz.icono :name="$icon" class="size-5" />
        </span>
        <h1 class="relative text-[22px] font-bold tracking-tight">{{ $title }}</h1>
        @if ($subtitle)
            <p class="relative mt-1.5 text-[13px] text-[#dbe4ff]">{{ $subtitle }}</p>
        @endif
    </div>
    {{ $slot }}
</section>
