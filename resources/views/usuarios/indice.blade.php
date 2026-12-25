{{-- Listado de usuarios (`users.index`). Recibe: $users (paginador). --}}
@use('App\Support\Format')

@php
    $columns = [
        ['label' => 'Usuario', 'icon' => 'user'],
        ['label' => 'Correo', 'icon' => 'mail'],
        ['label' => 'Rol', 'icon' => 'shield-check'],
        ['label' => 'Alta', 'icon' => 'calendar-days'],
        ['label' => 'Acciones', 'icon' => 'settings-2', 'align' => 'right'],
    ];
@endphp

<x-disenos.app title="Usuarios">
    <div class="space-y-6">
        {{-- Encabezado: título del módulo y botón para crear. --}}
        <x-interfaz.encabezado-pagina eyebrow="Acceso y permisos" title="Usuarios" description="Administra las cuentas del personal y su rol en el sistema." icon="user-cog" tone="amber">
            <x-interfaz.boton :href="route('users.create')" icon="plus">Nuevo usuario</x-interfaz.boton>
        </x-interfaz.encabezado-pagina>

        {{-- Tarjeta con el listado. --}}
        <x-interfaz.tarjeta class="overflow-hidden">
            <x-interfaz.tarjeta.encabezado title="Listado registrado" description="Personal con acceso al sistema (administrador, recepción o guardia)">
                <x-interfaz.insignia tone="amber">{{ $users->total() }} usuarios</x-interfaz.insignia>
            </x-interfaz.tarjeta.encabezado>

            {{-- Con registros: tabla y paginación. Sin registros: estado vacío con acción para crear. --}}
            @if ($users->isNotEmpty())
                <x-interfaz.tabla :$columns class="min-w-190">
                    @foreach ($users as $user)
                        <x-interfaz.tabla.fila>
                            <x-interfaz.tabla.celda>
                                <div class="flex items-center gap-3">
                                    <x-interfaz.avatar :name="$user->name" />
                                    <span class="font-semibold text-ink">{{ $user->name }}</span>
                                </div>
                            </x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda class="text-slate-700">{{ $user->email }}</x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda><x-interfaz.insignia-rol :role="$user->role" /></x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda class="text-slate-600">{{ Format::date($user->created_at) }}</x-interfaz.tabla.celda>
                            <x-interfaz.tabla.celda align="right">
                                <div class="flex justify-end gap-2">
                                    <x-interfaz.boton :href="route('users.show', $user->id)" variant="ghost" size="sm" icon="eye">Ver</x-interfaz.boton>
                                    <x-interfaz.boton :href="route('users.edit', $user->id)" variant="secondary" size="sm" icon="pencil">Editar</x-interfaz.boton>
                                    <x-interfaz.boton-eliminar :url="route('users.destroy', $user->id)" :name="$user->name" />
                                </div>
                            </x-interfaz.tabla.celda>
                        </x-interfaz.tabla.fila>
                    @endforeach
                </x-interfaz.tabla>
                <x-interfaz.paginacion :paginator="$users" noun="usuarios" />
            @else
                <x-interfaz.estado-vacio icon="user-cog" title="Aún no hay usuarios registrados" description="Registra al personal que operará el sistema y asígnale un rol.">
                    <x-interfaz.boton :href="route('users.create')" icon="plus">Crear usuario</x-interfaz.boton>
                </x-interfaz.estado-vacio>
            @endif
        </x-interfaz.tarjeta>
    </div>

    {{-- Confirmación antes de eliminar; la abren los botones "Eliminar" de la tabla. --}}
    <x-interfaz.dialogo-confirmacion>
        <x-slot:title>¿Eliminar a "<span x-text="name"></span>"?</x-slot:title>
        También se eliminarán todas las visitas registradas por este usuario. Esta acción no se puede deshacer.
    </x-interfaz.dialogo-confirmacion>
</x-disenos.app>
