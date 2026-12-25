{{-- Ficha de un visitante (`visitors.show`). Recibe: $visitor. --}}
@use('App\Support\Format')

<x-disenos.app :title="$visitor->full_name">
    <div class="mx-auto max-w-3xl space-y-6">
        <x-interfaz.boton :href="route('visitors.index')" variant="ghost" size="sm" icon="arrow-left">Volver a visitantes</x-interfaz.boton>

        {{-- Ficha: banner, avatar con nombre, botón Editar y datos. --}}
        <x-interfaz.tarjeta class="overflow-hidden">
            <div class="h-20 bg-linear-to-r from-cobalt-600 to-sky-500" aria-hidden="true"></div>
            <div class="px-6 pb-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    {{-- Solo el avatar se monta sobre el banner; el texto queda debajo para que se lea. --}}
                    <div class="flex items-start gap-4">
                        <x-interfaz.avatar :name="$visitor->full_name" size="lg" class="-mt-8" />
                        <div class="pt-3">
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-cobalt-600">Visitante</p>
                            <h1 class="text-2xl font-bold tracking-tight text-ink">{{ $visitor->full_name }}</h1>
                        </div>
                    </div>
                    <x-interfaz.boton :href="route('visitors.edit', $visitor->id)" icon="pencil">Editar</x-interfaz.boton>
                </div>

                {{-- Datos del visitante; «No registrado» si no tiene teléfono. --}}
                <dl class="mt-8 grid gap-6 border-t border-slate-100 pt-6 sm:grid-cols-2">
                    <x-interfaz.dato-detalle icon="id-card" label="Identificación"><span class="font-mono">{{ $visitor->identification_number }}</span></x-interfaz.dato-detalle>
                    <x-interfaz.dato-detalle icon="phone" label="Teléfono">
                        @if ($visitor->phone)
                            {{ $visitor->phone }}
                        @else
                            <x-interfaz.insignia>No registrado</x-interfaz.insignia>
                        @endif
                    </x-interfaz.dato-detalle>
                    <x-interfaz.dato-detalle icon="calendar-days" label="Fecha de registro">{{ Format::dateTime($visitor->created_at) }}</x-interfaz.dato-detalle>
                    <x-interfaz.dato-detalle icon="refresh-cw" label="Última actualización">{{ Format::dateTime($visitor->updated_at) }}</x-interfaz.dato-detalle>
                </dl>
            </div>
        </x-interfaz.tarjeta>
    </div>
</x-disenos.app>
