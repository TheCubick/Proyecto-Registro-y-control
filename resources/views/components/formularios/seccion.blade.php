{{-- Agrupa campos relacionados bajo un subtítulo numerado. - step: número de sección. --}}
@props(['title', 'step'])

<fieldset class="space-y-4">
    <legend class="mb-4 flex items-center gap-2.5 text-sm font-bold text-ink">
        <span class="inline-flex size-6 items-center justify-center rounded-full border-2 border-cobalt-600 text-xs font-semibold text-cobalt-600">{{ $step }}</span>
        {{ $title }}
    </legend>
    {{ $slot }}
</fieldset>
