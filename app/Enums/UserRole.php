<?php

namespace App\Enums;

/**
 * Roles de usuario (`users.role`) y cómo se muestran en la interfaz.
 *
 * Los valores coinciden con el enum de la migración de `users`.
 */
enum UserRole: string
{
    case Admin = 'admin';
    case Recepcion = 'recepcion';
    case Guardia = 'guardia';

    /** Etiqueta visible del rol. */
    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrador',
            self::Recepcion => 'Recepción',
            self::Guardia => 'Guardia',
        };
    }

    /** Color de la insignia del rol. */
    public function tone(): string
    {
        return match ($this) {
            self::Admin => 'amber',
            self::Recepcion => 'sky',
            self::Guardia => 'slate',
        };
    }

    /**
     * Opciones para un `<select>` (valor => texto).
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return array_combine(
            array_column(self::cases(), 'value'),
            array_map(fn (self $role): string => $role->label(), self::cases()),
        );
    }
}
