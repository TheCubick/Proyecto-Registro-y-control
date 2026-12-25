{{--
    Insignia del estado de una visita: "En edificio" (verde, con pulso),
    "Salida registrada" (gris) o "Cancelada" (rosa).
    - status: valor de `visits.status`.
--}}
@props(['status'])

@php
    // Etiqueta, color e icono salen del enum; solo «dentro» usa el punto pulsante.
    $status = \App\Enums\VisitStatus::from($status);
    $active = $status === \App\Enums\VisitStatus::Dentro;
@endphp

<x-interfaz.insignia :tone="$status->tone()" :icon="$status->icon()" :dot="$active" :pulse="$active">{{ $status->label() }}</x-interfaz.insignia>
