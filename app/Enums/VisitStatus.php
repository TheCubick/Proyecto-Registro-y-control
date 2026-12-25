<?php

namespace App\Enums;

/**
 * Estados de una visita (`visits.status`) y cómo se muestran en la interfaz.
 *
 * Los valores coinciden con el enum de la migración y con el `Rule::in` de las FormRequests.
 */
enum VisitStatus: string
{
    case Dentro = 'dentro';
    case Completado = 'completado';
    case Cancelado = 'cancelado';

    /** Etiqueta de la insignia en listados y fichas. */
    public function label(): string
    {
        return match ($this) {
            self::Dentro => 'En edificio',
            self::Completado => 'Salida registrada',
            self::Cancelado => 'Cancelada',
        };
    }

    /** Color semántico (mismas claves que `insignia` y `tabla.fila`). */
    public function tone(): string
    {
        return match ($this) {
            self::Dentro => 'emerald',
            self::Completado => 'slate',
            self::Cancelado => 'rose',
        };
    }

    /** Nombre del icono de Lucide. */
    public function icon(): string
    {
        return match ($this) {
            self::Dentro => 'door-open',
            self::Completado => 'circle-check',
            self::Cancelado => 'circle-x',
        };
    }

    /**
     * Opciones para un `<select>` (valor => texto).
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        // El texto del selector es el propio nombre del caso (Dentro, Completado, Cancelado).
        return array_column(self::cases(), 'name', 'value');
    }
}
