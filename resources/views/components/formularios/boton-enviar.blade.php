{{--
    Botón de envío: mientras `processing` (Alpine) es true se bloquea, gira el icono y cambia el texto.
    - icon: icono en reposo.   - processing-text: texto durante el envío.   - slot: texto en reposo.
--}}
@props(['icon', 'processingText'])

<x-interfaz.boton type="submit" x-bind:disabled="processing" {{ $attributes }}>
    <x-interfaz.icono :name="$icon" x-show="!processing" />
    <x-interfaz.icono name="loader-circle" class="animate-spin" x-show="processing" x-cloak />
    <span x-show="!processing">{{ $slot }}</span>
    <span x-show="processing" x-cloak>{{ $processingText }}</span>
</x-interfaz.boton>
