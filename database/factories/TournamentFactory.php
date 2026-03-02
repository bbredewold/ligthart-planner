<?php

namespace Database\Factories;

use App\Enums\TournamentStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tournament>
 */
class TournamentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true).' Toernooi',
            'description' => fake()->optional()->sentence(),
            'date' => fake()->dateTimeBetween('+1 week', '+3 months'),
            'start_time' => fake()->time('H:i', '14:00'),
            'max_teams' => fake()->randomElement([8, 12, 16, 24, null]),
            'match_duration_minutes' => 15,
            'break_duration_minutes' => 5,
            'teams_advancing_per_pool' => 1,
            'status' => TournamentStatus::Draft,
            'notes' => fake()->optional()->paragraph(),
        ];
    }

    public function registrationOpen(): static
    {
        return $this->state(fn () => [
            'status' => TournamentStatus::RegistrationOpen,
        ]);
    }

    public function inProgress(): static
    {
        return $this->state(fn () => [
            'status' => TournamentStatus::InProgress,
        ]);
    }
}
