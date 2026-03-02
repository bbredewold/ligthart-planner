<?php

namespace Database\Seeders;

use App\Enums\TournamentStatus;
use App\Models\Court;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentLevel;
use Illuminate\Database\Seeder;

class TournamentSeeder extends Seeder
{
    public function run(): void
    {
        $tournament = Tournament::factory()->create([
            'name' => 'Voorjaarstoernooi 2026',
            'date' => '2026-04-12',
            'start_time' => '09:00',
            'max_teams' => 16,
            'status' => TournamentStatus::RegistrationOpen,
        ]);

        $levelA = TournamentLevel::factory()->create([
            'tournament_id' => $tournament->id,
            'name' => 'A',
            'sort_order' => 0,
        ]);

        $levelB = TournamentLevel::factory()->create([
            'tournament_id' => $tournament->id,
            'name' => 'B',
            'sort_order' => 1,
        ]);

        $levelC = TournamentLevel::factory()->create([
            'tournament_id' => $tournament->id,
            'name' => 'C',
            'sort_order' => 2,
        ]);

        foreach (range(1, 4) as $i) {
            Court::factory()->create([
                'tournament_id' => $tournament->id,
                'name' => "Veld {$i}",
                'sort_order' => $i - 1,
            ]);
        }

        $levels = [$levelA, $levelB, $levelC];

        foreach (range(1, 12) as $i) {
            Team::factory()->create([
                'tournament_id' => $tournament->id,
                'tournament_level_id' => $levels[($i - 1) % 3]->id,
            ]);
        }
    }
}
