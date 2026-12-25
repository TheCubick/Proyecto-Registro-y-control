{{--
    Alta y edición de visitantes (`visitors.create` / `visitors.edit`).
    Recibe: $visitor (solo en edición). Valida StoreVisitorRequest / UpdateVisitorRequest.
--}}
@php
    // Si llega un registro el formulario edita (PUT); si no, crea uno nuevo (POST).
    $visitor ??= null;
    $title = $visitor ? 'Editar visitante' : 'Nuevo visitante';
@endphp

<x-disenos.app :$title>
    <x-formularios.contenedor
        :$title
        subtitle="Completa los datos de la persona tal como aparecen en su identificación."
        icon="user-plus"
        :action="$visitor ? route('visitors.update', $visitor->id) : route('visitors.store')"
        :method="$visitor ? 'PUT' : 'POST'"
    >
        <x-formularios.campo-texto name="full_name" label="Nombre completo" icon="user-round" :value="$visitor?->full_name" placeholder="Ej. María López Hernández" autocomplete="name" required />
        <x-formularios.campo-texto name="identification_number" label="Número de identificación" icon="id-card" :value="$visitor?->identification_number" placeholder="Ej. LOHM900101" hint="INE, licencia de conducir o credencial institucional." required />
        <x-formularios.campo-texto name="phone" type="tel" label="Teléfono" icon="phone" :value="$visitor?->phone" placeholder="Ej. 961 123 4567" autocomplete="tel" optional />

        <x-formularios.acciones :cancel-href="route('visitors.index')" :editing="(bool) $visitor" />
    </x-formularios.contenedor>
</x-disenos.app>
