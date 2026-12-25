<?php

namespace Tests\Unit;

use App\Support\Format;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

/**
 * Formato de fechas, duraciones e iniciales que usan las vistas Blade.
 */
class FormatTest extends TestCase
{
    // Fechas en español, con hora de 12 horas y texto alternativo si no hay valor.
    public function test_fechas(): void
    {
        $this->assertSame('19 oct 2026', Format::date(Carbon::create(2026, 10, 19)));
        $this->assertSame('19 oct 2026, 12:05 a.m.', Format::dateTime(Carbon::create(2026, 10, 19, 0, 5)));
        $this->assertSame('19 oct 2026, 12:30 p.m.', Format::dateTime(Carbon::create(2026, 10, 19, 12, 30)));
        $this->assertSame('—', Format::dateTime(null));
    }

    // Duraciones en minutos, horas y días; null si las fechas están invertidas.
    public function test_duraciones(): void
    {
        $inicio = Carbon::create(2026, 10, 19, 10);

        $this->assertSame('45 min', Format::duration($inicio, $inicio->copy()->addMinutes(45)));
        $this->assertSame('2 h 15 min', Format::duration($inicio, $inicio->copy()->addMinutes(135)));
        $this->assertSame('3 d 4 h', Format::duration($inicio, $inicio->copy()->addHours(76)));
        $this->assertNull(Format::duration($inicio, $inicio->copy()->subHour()));
    }

    // Iniciales: máximo dos, con acentos y sin nombre.
    public function test_iniciales(): void
    {
        $this->assertSame('ÁL', Format::initials('  álvaro   lópez pérez '));
        $this->assertSame('A', Format::initials('Ana'));
        $this->assertSame('?', Format::initials(null));
    }
}
