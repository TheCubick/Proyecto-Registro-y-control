{{--
    Indicador de progreso de un formulario por pasos: círculos numerados, conectores y etiquetas.
    Se usa dentro de un `x-data` que defina `step` (paso actual, base 0) y `stateOf(indice)`,
    que devuelve done | active | error | pending. Los colores dependen de `data-state`.
    - steps: lista de nombres.
--}}
@props(['steps'])

<ol class="flex items-start px-4 pb-2 pt-6 sm:px-8" aria-label="Progreso del registro">
    @foreach ($steps as $label)
        <li
            class="group relative flex flex-1 flex-col items-center"
            data-state="{{ $loop->first ? 'active' : 'pending' }}"
            x-bind:data-state="stateOf({{ $loop->index }})"
            x-bind:aria-current="step === {{ $loop->index }} ? 'step' : null"
        >
            {{-- Línea conectora con el paso anterior; se rellena al llegar a este paso. --}}
            @unless ($loop->first)
                <span class="absolute right-1/2 top-4 h-0.5 w-full -translate-y-1/2 bg-slate-200" aria-hidden="true">
                    <span
                        class="block h-full origin-left scale-x-0 bg-cobalt-600 transition-transform duration-300 data-reached:scale-x-100"
                        x-bind:data-reached="step >= {{ $loop->index }} ? 'true' : null"
                    ></span>
                </span>
            @endunless

            {{-- Círculo del paso: ✓ si está completado; el número en los demás casos. --}}
            <span class="relative z-10 inline-flex size-8 items-center justify-center rounded-full border-2 border-slate-200 bg-surface text-[13px] font-semibold text-slate-400 transition group-data-[state=active]:scale-108 group-data-[state=active]:border-cobalt-600 group-data-[state=active]:text-cobalt-600 group-data-[state=active]:shadow-[0_0_0_4px_rgb(61_82_213/0.15)] group-data-[state=done]:border-cobalt-600 group-data-[state=done]:bg-cobalt-600 group-data-[state=done]:text-white group-data-[state=error]:border-rose-500 group-data-[state=error]:bg-rose-50 group-data-[state=error]:text-rose-600">
                <x-interfaz.icono name="check" stroke-width="3" class="hidden size-4 group-data-[state=done]:block" />
                <span class="group-data-[state=done]:hidden">{{ $loop->iteration }}</span>
            </span>

            {{-- Nombre del paso. --}}
            <span class="mt-1.5 text-center text-xs font-medium text-slate-500 group-data-[state=active]:font-semibold group-data-[state=active]:text-cobalt-600 group-data-[state=error]:text-rose-600">{{ $label }}</span>
        </li>
    @endforeach
</ol>
