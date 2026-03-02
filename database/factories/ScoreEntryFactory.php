<?php

namespace Database\Factories;

use App\Models\TournamentMatch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ScoreEntry>
 */
class ScoreEntryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tournament_match_id' => TournamentMatch::factory(),
            'set_number' => 1,
            'home_score' => fake()->numberBetween(15, 25),
            'away_score' => fake()->numberBetween(15, 25),
            'entered_by_ip' => fake()->ipv4(),
            'entered_at' => now(),
        ];
    }
}
