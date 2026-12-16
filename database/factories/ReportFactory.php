<?php

namespace Database\Factories;

use App\Models\Report;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'number' => fake()->numerify('aaa-###'),
            'description' => fake()->paragraph(),
            'created_at' => fake()->dateTimeBetween('-1 week', 'now'),
            'status_id' => 1
        ];
    }
}
