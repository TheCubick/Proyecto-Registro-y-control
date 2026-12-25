{{-- Ficha de un usuario (`users.show`). Recibe: $user. --}}
@use('App\Support\Format')

<x-disenos.app :title="$user->name">
    <div class="mx-auto max-w-3xl space-y-6">
        <x-interfaz.boton :href="route('users.index')" variant="ghost" size="sm" icon="arrow-left">Volver a usuarios</x-interfaz.boton>

        {{-- Ficha: banner, avatar con nombre, botón Editar y datos. --}}
        <x-interfaz.tarjeta class="overflow-hidden">
            <div class="h-20 bg-linear-to-r from-amber-500 to-cobalt-600" aria-hidden="true"></div>
            <div class="px-6 pb-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    {{-- Solo el avatar se monta sobre el banner; el texto queda debajo para que se lea. --}}
                    <div class="flex items-start gap-4">
                        <x-interfaz.avatar :name="$user->name" size="lg" class="-mt-8" />
                        <div class="pt-3">
                            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-amber-600">Usuario</p>
                            <h1 class="text-2xl font-bold tracking-tight text-ink">{{ $user->name }}</h1>
                        </div>
                    </div>
                    <x-interfaz.boton :href="route('users.edit', $user->id)" icon="pencil">Editar</x-interfaz.boton>
                </div>

                {{-- Datos del usuario: correo, rol y fechas. --}}
                <dl class="mt-8 grid gap-6 border-t border-slate-100 pt-6 sm:grid-cols-2">
                    <x-interfaz.dato-detalle icon="mail" label="Correo electrónico">{{ $user->email }}</x-interfaz.dato-detalle>
                    <x-interfaz.dato-detalle icon="shield-check" label="Rol"><x-interfaz.insignia-rol :role="$user->role" /></x-interfaz.dato-detalle>
                    <x-interfaz.dato-detalle icon="calendar-days" label="Fecha de registro">{{ Format::dateTime($user->created_at) }}</x-interfaz.dato-detalle>
                    <x-interfaz.dato-detalle icon="refresh-cw" label="Última actualización">{{ Format::dateTime($user->updated_at) }}</x-interfaz.dato-detalle>
                </dl>
            </div>
        </x-interfaz.tarjeta>
    </div>
</x-disenos.app>
