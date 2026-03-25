<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Doctor>
 */
class DoctorFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),

            'specialty' => fake()->randomElement([
                'cardiologue',
                'dermatologue',
                'generaliste'
            ]),

            'city' => fake()->city(),

            'years_of_experience' => fake()->numberBetween(1, 40),

            'consultation_price' => fake()->randomFloat(2, 100, 1000),
            'available_days' => fake()->randomElement([
                'lundi,mardi',
                'mercredi,jeudi',
                'vendredi,samedi',
                'lundi,mercredi,vendredi'
            ]),
        ];
    }
}
