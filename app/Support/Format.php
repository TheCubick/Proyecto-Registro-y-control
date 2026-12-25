<?php

namespace App\Support;

use Carbon\CarbonInterface;

/**
 * Formato de fechas, duraciones y nombres para las vistas Blade.
 *
 * Las fechas salen en la zona horaria de la aplicación (`config/app.php`) y en
 * español, sin depender de `APP_LOCALE`.
 */
class Format
{
    /**
     * Fecha y hora (p. ej. "19 oct 2026, 10:30 a.m.").
     *
     * @param  string  $fallback  Texto a mostrar si no hay fecha.
     */
    public static function dateTime(?CarbonInterface $value, string $fallback = '—'): string
    {
        // Sin fecha se muestra el texto alternativo.
        if (! $value) {
            return $fallback;
        }

        return self::date($value).', '.$value->format('g:i').($value->hour < 12 ? ' a.m.' : ' p.m.');
    }

    /**
     * Solo la fecha (p. ej. "19 oct 2026").
     *
     * @param  string  $fallback  Texto a mostrar si no hay fecha.
     */
    public static function date(?CarbonInterface $value, string $fallback = '—'): string
    {
        // Carbon abrevia el mes con punto ("oct."); se quita para que quede "19 oct 2026".
        return $value ? str_replace('.', '', $value->locale('es')->isoFormat('D MMM YYYY')) : $fallback;
    }

    /**
     * Duración entre dos fechas (p. ej. "2 h 15 min" o "3 d 4 h").
     *
     * @param  CarbonInterface|null  $end  Si es null se calcula hasta ahora.
     * @return string|null null si el fin es anterior al inicio.
     */
    public static function duration(CarbonInterface $start, ?CarbonInterface $end = null): ?string
    {
        // Minutos con signo: un valor negativo indica fechas invertidas.
        $minutes = (int) $start->diffInMinutes($end ?? now());

        if ($minutes < 0) {
            return null;
        }

        // Se descompone en días, horas y minutos restantes.
        $days = intdiv($minutes, 1440);
        $hours = intdiv($minutes % 1440, 60);
        $rest = $minutes % 60;

        return match (true) {
            // Para estancias largas solo se muestran días y horas.
            $days > 0 => "{$days} d {$hours} h",
            $hours > 0 => "{$hours} h {$rest} min",
            default => "{$rest} min",
        };
    }

    /**
     * Iniciales de un nombre (máximo dos letras) para los avatares.
     */
    public static function initials(?string $name): string
    {
        // Primera letra de las dos primeras palabras, en mayúscula; "?" si no hay nombre.
        return str($name ?? '')
            ->squish()
            ->explode(' ')
            ->take(2)
            ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('') ?: '?';
    }
}
