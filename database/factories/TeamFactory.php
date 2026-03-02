<?php

namespace Database\Factories;

use App\Models\Tournament;
use App\Models\TournamentLevel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Team>
 */
class TeamFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tournament_id' => Tournament::factory(),
            'tournament_level_id' => null,
            'name' => fake()->city().' '.fake()->randomElement(['VC', 'VV', 'Smashers', 'Spikers', 'Setters']),
            'contact_name' => fake()->name(),
            'contact_email' => fake()->safeEmail(),
            'contact_phone' => fake()->optional()->phoneNumber(),
        ];
    }

    public function withLevel(?TournamentLevel $level = null): static
    {
        return $this->state(fn () => [
            'tournament_level_id' => $level?->id ?? TournamentLevel::factory(),
        ]);
    }
}
