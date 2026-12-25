{{--
    Tabla con desplazamiento propio y encabezado fijo; las filas aparecen en cascada.
    - columns: lista de ['label' => ..., 'icon' => ..., 'align' => 'right'] (icon y align opcionales).
    - slot: filas `<x-interfaz.tabla.fila>`.   Las clases extra van a <table> (p. ej. un ancho mínimo).
--}}
@props(['columns'])

<div class="max-h-[70vh] overflow-auto">
    <table {{ $attributes->class('w-full border-separate border-spacing-0 text-left text-sm') }}>
        <thead>
            <tr>
                @foreach ($columns as $column)
                    @php
                        $right = ($column['align'] ?? 'left') === 'right';
                    @endphp
                    <th scope="col" @class(['sticky top-0 z-10 border-b border-slate-200 bg-slate-50/95 px-5 py-3 text-[11px] font-semibold uppercase tracking-[0.08em] text-slate-500 backdrop-blur', 'text-right' => $right])>
                        <span class="inline-flex items-center gap-1.5">
                            @isset($column['icon'])
                                <x-interfaz.icono :name="$column['icon']" class="size-3.5 text-slate-400" />
                            @endisset
                            {{ $column['label'] }}
                        </span>
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody class="escalonado">
            {{ $slot }}
        </tbody>
    </table>
</div>
