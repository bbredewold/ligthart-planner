<?php

namespace Database\Factories;

use App\Enums\MatchRound;
use App\Enums\MatchStatus;
use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TournamentMatch>
 */
class TournamentMatchFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tournament_id' => Tournament::factory(),
            'pool_id' => null,
            'court_id' => null,
            'home_team_id' => Team::factory(),
            'away_team_id' => Team::factory(),
            'scheduled_at' => null,
            'round' => MatchRound::Pool,
            'match_number' => 0,
            'status' => MatchStatus::Scheduled,
            'winner_team_id' => null,
            'score_token' => Str::uuid()->toString(),
            'notes' => null,
        ];
    }
}
