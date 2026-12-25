{{--
    Alta y edición de usuarios (`users.create` / `users.edit`).
    Recibe: $user (solo en edición). Pendiente en el backend: StoreUserRequest / UpdateUserRequest
    y guardar el rol (hoy UserController solo toma name, email y password).
--}}
@use('App\Enums\UserRole')

@php
    // Si llega un registro el formulario edita (PUT); si no, crea uno nuevo (POST).
    $user ??= null;
    $title = $user ? 'Editar usuario' : 'Nuevo usuario';
@endphp

<x-disenos.app :$title>
    <x-formularios.contenedor
        :$title
        subtitle="Completa los datos de la cuenta y asigna su rol."
        icon="user-cog"
        :action="$user ? route('users.update', $user->id) : route('users.store')"
        :method="$user ? 'PUT' : 'POST'"
    >
        <x-formularios.campo-texto name="name" label="Nombre completo" icon="user" :value="$user?->name" placeholder="Ej. María López" required />
        <x-formularios.campo-texto name="email" type="email" label="Correo electrónico" icon="mail" :value="$user?->email" placeholder="Ej. usuario@institucion.mx" required />
        {{-- Rol: define los permisos (admin | recepcion | guardia). --}}
        <x-formularios.campo-seleccion name="role" label="Rol" icon="shield-check" :value="$user?->role ?? 'guardia'" :options="UserRole::options()" required />
        {{-- Contraseña: obligatoria al crear; al editar, vacía significa conservar la actual. --}}
        <x-formularios.campo-texto
            name="password" type="password" label="Contraseña" icon="key-round" placeholder="Mínimo 8 caracteres" autocomplete="new-password"
            :hint="$user ? 'Déjala vacía para conservar la actual.' : null"
            :optional="(bool) $user"
            :required="! $user"
        />

        <x-formularios.acciones :cancel-href="route('users.index')" :editing="(bool) $user" />
    </x-formularios.contenedor>
</x-disenos.app>
