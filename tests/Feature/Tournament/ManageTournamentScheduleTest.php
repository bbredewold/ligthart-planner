<?php

use App\Enums\MatchRound;
use App\Enums\MatchStatus;
use App\Filament\Resources\Tournaments\Pages\ManageTournamentSchedule;
use App\Models\Court;
use App\Models\Pool;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use App\Services\PoolService;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

/**
 * Helper to create a tournament with pools, teams, courts, and matches.
 */
function createScheduleTestTournament(int $teamsPerPool = 3, int $courtCount = 2): Tournament
{
    $tournament = Tournament::factory()->create([
        'start_time' => '09:00',
        'match_duration_minutes' => 15,
        'break_duration_minutes' => 5,
    ]);

    $poolService = app(PoolService::class);

    $pool = Pool::factory()->create([
        'tournament_id' => $tournament->id,
        'name' => 'Poule A',
        'sort_order' => 0,
    ]);

    $teams = Team::factory()->count($teamsPerPool)->create([
        'tournament_id' => $tournament->id,
    ]);
    $pool->teams()->attach($teams->pluck('id'));

    $poolService->generateRoundRobinMatches($pool);

    for ($i = 0; $i < $courtCount; $i++) {
        Court::factory()->create([
            'tournament_id' => $tournament->id,
            'name' => 'Veld '.($i + 1),
            'sort_order' => $i,
        ]);
    }

    return $tournament;
}

test('can render schedule page', function () {
    $tournament = Tournament::factory()->create();

    livewire(ManageTournamentSchedule::class, ['record' => $tournament->id])
        ->assertSuccessful();
});

test('can list pool matches', function () {
    $tournament = createScheduleTestTournament();

    $matches = $tournament->matches()->where('round', MatchRound::Pool)->get();

    livewire(ManageTournamentSchedule::class, ['record' => $tournament->id])
        ->assertCanSeeTableRecords($matches);
});

test('can generate schedule via header action', function () {
    $tournament = createScheduleTestTournament(teamsPerPool: 3, courtCount: 2);

    livewire(ManageTournamentSchedule::class, ['record' => $tournament->id])
        ->callTableAction('generateSchedule')
        ->assertNotified();

    // All matches should now have scheduled_at and court_id
    $unscheduled = $tournament->matches()
        ->whereNull('scheduled_at')
        ->count();

    expect($unscheduled)->toBe(0);
});

test('can clear schedule via header action', function () {
    $tournament = createScheduleTestTournament(teamsPerPool: 3, courtCount: 1);

    // Generate schedule first
    app(\App\Services\ScheduleService::class)->generateSchedule($tournament);

    livewire(ManageTournamentSchedule::class, ['record' => $tournament->id])
        ->callTableAction('clearSchedule')
        ->assertNotified();

    $scheduled = $tournament->matches()
        ->where('status', MatchStatus::Scheduled)
        ->whereNotNull('scheduled_at')
        ->count();

    expect($scheduled)->toBe(0);
});

test('can edit match court and time', function () {
    $tournament = createScheduleTestTournament(teamsPerPool: 2, courtCount: 1);

    $match = $tournament->matches()->first();
    $court = $tournament->courts()->first();

    livewire(ManageTournamentSchedule::class, ['record' => $tournament->id])
        ->callTableAction('edit', $match, data: [
            'court_id' => $court->id,
            'scheduled_at' => '2026-06-15 10:00:00',
        ])
        ->assertHasNoTableActionErrors();

    $match->refresh();
    expect($match->court_id)->toBe($court->id);
    expect($match->scheduled_at->format('Y-m-d H:i:s'))->toBe('2026-06-15 10:00:00');
});
