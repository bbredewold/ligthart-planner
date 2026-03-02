<?php

use App\Enums\MatchStatus;
use App\Models\Court;
use App\Models\Pool;
use App\Models\Team;
use App\Models\Tournament;
use App\Services\PoolService;
use App\Services\ScheduleService;

beforeEach(function () {
    $this->scheduleService = app(ScheduleService::class);
    $this->poolService = app(PoolService::class);
});

/**
 * Helper to create a tournament with pools, teams, courts, and generated matches.
 */
function createTournamentWithMatches(
    int $teamsPerPool = 4,
    int $poolCount = 2,
    int $courtCount = 2,
): Tournament {
    $tournament = Tournament::factory()->create([
        'start_time' => '09:00',
        'match_duration_minutes' => 15,
        'break_duration_minutes' => 5,
    ]);

    $poolService = app(PoolService::class);

    for ($i = 0; $i < $poolCount; $i++) {
        $pool = Pool::factory()->create([
            'tournament_id' => $tournament->id,
            'name' => 'Poule '.chr(65 + $i),
            'sort_order' => $i,
        ]);

        $teams = Team::factory()->count($teamsPerPool)->create([
            'tournament_id' => $tournament->id,
        ]);
        $pool->teams()->attach($teams->pluck('id'));

        $poolService->generateRoundRobinMatches($pool);
    }

    for ($i = 0; $i < $courtCount; $i++) {
        Court::factory()->create([
            'tournament_id' => $tournament->id,
            'name' => 'Veld '.($i + 1),
            'sort_order' => $i,
        ]);
    }

    return $tournament;
}

test('generates schedule for all pool matches', function () {
    $tournament = createTournamentWithMatches(teamsPerPool: 3, poolCount: 2, courtCount: 2);

    // 3 teams per pool = 3 matches per pool = 6 total
    expect($tournament->matches()->count())->toBe(6);

    $count = $this->scheduleService->generateSchedule($tournament);

    expect($count)->toBe(6);
});

test('all matches get court_id and scheduled_at after scheduling', function () {
    $tournament = createTournamentWithMatches(teamsPerPool: 3, poolCount: 2, courtCount: 2);

    $this->scheduleService->generateSchedule($tournament);

    $unscheduled = $tournament->matches()
        ->whereNull('scheduled_at')
        ->orWhereNull('court_id')
        ->count();

    expect($unscheduled)->toBe(0);
});

test('no back-to-back matches for any team', function () {
    $tournament = createTournamentWithMatches(teamsPerPool: 4, poolCount: 2, courtCount: 2);

    $this->scheduleService->generateSchedule($tournament);

    $matches = $tournament->matches()
        ->orderBy('scheduled_at')
        ->get();

    $teamLastTime = [];
    $slotDuration = $tournament->match_duration_minutes + $tournament->break_duration_minutes;

    foreach ($matches as $match) {
        foreach ([$match->home_team_id, $match->away_team_id] as $teamId) {
            if (isset($teamLastTime[$teamId])) {
                $gap = abs($match->scheduled_at->diffInMinutes($teamLastTime[$teamId]));
                expect($gap)->toBeGreaterThanOrEqual($slotDuration * 2,
                    "Team {$teamId} plays back-to-back with only {$gap} minutes gap");
            }
            $teamLastTime[$teamId] = $match->scheduled_at;
        }
    }
});

test('no double bookings on same court at same time', function () {
    $tournament = createTournamentWithMatches(teamsPerPool: 4, poolCount: 2, courtCount: 2);

    $this->scheduleService->generateSchedule($tournament);

    $matches = $tournament->matches()->get();
    $courtTimeSlots = [];

    foreach ($matches as $match) {
        $key = $match->court_id.'-'.$match->scheduled_at->format('Y-m-d H:i');
        expect(isset($courtTimeSlots[$key]))->toBeFalse(
            "Double booking on court {$match->court_id} at {$match->scheduled_at->format('H:i')}"
        );
        $courtTimeSlots[$key] = true;
    }
});

test('pool matches are interleaved across time slots', function () {
    $tournament = createTournamentWithMatches(teamsPerPool: 3, poolCount: 2, courtCount: 2);

    $this->scheduleService->generateSchedule($tournament);

    // Get matches per time slot
    $matchesBySlot = $tournament->matches()
        ->orderBy('scheduled_at')
        ->get()
        ->groupBy(fn ($m) => $m->scheduled_at->format('H:i'));

    // In at least some slots, matches from different pools should appear
    $slotsWithMultiplePools = $matchesBySlot->filter(function ($slotMatches) {
        return $slotMatches->pluck('pool_id')->unique()->count() > 1;
    });

    expect($slotsWithMultiplePools->count())->toBeGreaterThan(0);
});

test('works with only 1 court', function () {
    $tournament = createTournamentWithMatches(teamsPerPool: 3, poolCount: 1, courtCount: 1);

    // 3 teams = 3 matches
    $count = $this->scheduleService->generateSchedule($tournament);

    expect($count)->toBe(3);

    // All matches should be scheduled
    $scheduled = $tournament->matches()->whereNotNull('scheduled_at')->count();
    expect($scheduled)->toBe(3);
});

test('works with more courts than matches per slot', function () {
    $tournament = createTournamentWithMatches(teamsPerPool: 2, poolCount: 2, courtCount: 4);

    // 2 teams per pool = 1 match per pool = 2 total
    $count = $this->scheduleService->generateSchedule($tournament);

    expect($count)->toBe(2);
});

test('clearSchedule only clears Scheduled matches', function () {
    $tournament = createTournamentWithMatches(teamsPerPool: 3, poolCount: 1, courtCount: 1);

    $this->scheduleService->generateSchedule($tournament);

    // Mark one match as InProgress
    $match = $tournament->matches()->first();
    $match->update(['status' => MatchStatus::InProgress]);

    $cleared = $this->scheduleService->clearSchedule($tournament);

    // Only the 2 remaining Scheduled matches should be cleared
    expect($cleared)->toBe(2);

    // InProgress match should still have its schedule
    expect($match->fresh()->scheduled_at)->not->toBeNull();
    expect($match->fresh()->court_id)->not->toBeNull();
});

test('clearSchedule resets scheduled_at and court_id to null', function () {
    $tournament = createTournamentWithMatches(teamsPerPool: 3, poolCount: 1, courtCount: 1);

    $this->scheduleService->generateSchedule($tournament);

    $this->scheduleService->clearSchedule($tournament);

    $unscheduled = $tournament->matches()
        ->where('status', MatchStatus::Scheduled)
        ->whereNull('scheduled_at')
        ->whereNull('court_id')
        ->count();

    expect($unscheduled)->toBe(3);
});

test('validateSchedule detects unscheduled matches', function () {
    $tournament = createTournamentWithMatches(teamsPerPool: 3, poolCount: 1, courtCount: 1);

    // Don't schedule - matches have no scheduled_at
    $result = $this->scheduleService->validateSchedule($tournament);

    expect($result['valid'])->toBeFalse();
    expect($result['errors'])->not->toBeEmpty();
});

test('validateSchedule returns valid for properly scheduled tournament', function () {
    $tournament = createTournamentWithMatches(teamsPerPool: 3, poolCount: 1, courtCount: 1);

    $this->scheduleService->generateSchedule($tournament);

    $result = $this->scheduleService->validateSchedule($tournament);

    expect($result['valid'])->toBeTrue();
    expect($result['errors'])->toBeEmpty();
});

test('returns zero when no courts configured', function () {
    $tournament = createTournamentWithMatches(teamsPerPool: 3, poolCount: 1, courtCount: 0);

    $count = $this->scheduleService->generateSchedule($tournament);

    expect($count)->toBe(0);
});

test('returns zero when no matches to schedule', function () {
    $tournament = Tournament::factory()->create();
    Court::factory()->create(['tournament_id' => $tournament->id]);

    $count = $this->scheduleService->generateSchedule($tournament);

    expect($count)->toBe(0);
});

test('match numbers are sequential after scheduling', function () {
    $tournament = createTournamentWithMatches(teamsPerPool: 3, poolCount: 2, courtCount: 2);

    $this->scheduleService->generateSchedule($tournament);

    $numbers = $tournament->matches()
        ->orderBy('match_number')
        ->pluck('match_number')
        ->toArray();

    expect($numbers)->toBe(range(1, count($numbers)));
});
