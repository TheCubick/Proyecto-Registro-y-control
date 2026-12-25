{{-- Tarjeta base: superficie con borde sutil y sombra difusa. Admite clases adicionales. --}}
<div {{ $attributes->class('rounded-2xl border border-slate-200/50 bg-surface shadow-sm') }}>
    {{ $slot }}
</div>
