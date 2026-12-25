{{-- Insignia del rol de un usuario. - role: valor de `users.role`. --}}
@props(['role'])

@php
    $role = \App\Enums\UserRole::from($role);
@endphp

<x-interfaz.insignia :tone="$role->tone()">{{ $role->label() }}</x-interfaz.insignia>
