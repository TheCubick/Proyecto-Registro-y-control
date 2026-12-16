<?php

namespace Database\Factories;

use App\Models\departments;
use App\Models\User;
use App\Models\visitors;
use App\Models\visits;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<visits>
 */
class visitsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Datos ficticios; crea (si no se indican) un visitante, departamento y usuario relacionados.
        return [
            'visitor_id' => visitors::factory(),
            'department_id' => departments::factory(),
            'user_id' => User::factory(),
            // Motivo elegido al azar de una lista.
            'reason' => fake()->randomElement([
                'Reunión de trabajo',
                'Entrega de documentación',
                'Mantenimiento de equipos',
                'Presentación de propuesta',
            ]),
            // Gafete único con formato GAF-NN.
            'badge_number' => fake()->unique()->numerify('GAF-##'),
            // Entrada en algún momento de las últimas 48 horas.
            'entry_time' => now()->subHours(fake()->numberBetween(1, 48)),
            // Sin salida y estado 'dentro': la persona sigue en el edificio.
            'exit_time' => null,
            'status' => 'dentro',
        ];
    }
}
