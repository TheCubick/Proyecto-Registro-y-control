{{-- Celda de datos. - align: left | right. --}}
@props(['align' => 'left'])

<td {{ $attributes->class(['px-5 py-3.5 align-middle', 'text-right' => $align === 'right']) }}>{{ $slot }}</td>
