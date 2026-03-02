<?php

use App\Enums\MatchRound;
use App\Enums\MatchStatus;
use App\Models\Pool;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentLevel;
use App\Services\PoolService;

beforeEach(function () {
    $this->poolService = app(PoolService::class);
});

test('generates correct number of pools', function () {
    $tournament = Tournament::factory()->create();

    $pools = $this->poolService->generatePools($tournament, 3);

    expect($pools)->toHaveCount(3);
    expect($tournament->pools)->toHaveCount(3);
});

test('generates pools with alphabetical names', function () {
    $tournament = Tournament::factory()->create();

    $pools = $this->poolService->generatePools($tournament, 4);

    expect($pools->pluck('name')->toArray())->toBe([
        'Poule A', 'Poule B', 'Poule C', 'Poule D',
    ]);
});

test('generates pools with correct sort order', function () {
    $tournament = Tournament::factory()->create();

    $pools = $this->poolService->generatePools($tournament, 3);

    expect($pools->pluck('sort_order')->toArray())->toBe([0, 1, 2]);
});

test('auto-assigns teams evenly across pools', function () {
    $tournament = Tournament::factory()->create();
    Team::factory()->count(8)->create(['tournament_id' => $tournament->id]);
    $this->poolService->generatePools($tournament, 2);

    $this->poolService->autoAssignTeams($tournament);

    $tournament->load('pools.teams');
    expect($tournament->pools[0]->teams)->toHaveCount(4);
    expect($tournament->pools[1]->teams)->toHaveCount(4);
});

test('auto-assigns teams with odd count distributes correctly', function () {
    $tournament = Tournament::factory()->create();
    Team::factory()->count(7)->create(['tournament_id' => $tournament->id]);
    $this->poolService->generatePools($tournament, 2);

    $this->poolService->autoAssignTeams($tournament);

    $tournament->load('pools.teams');
    $counts = $tournament->pools->map(fn ($pool) => $pool->teams->count())->sort()->values();
    expect($counts->toArray())->toBe([3, 4]);
});

test('auto-assigns teams balanced by level via snake-draft', function () {
    $tournament = Tournament::factory()->create();
    $levelA = TournamentLevel::factory()->create(['tournament_id' => $tournament->id, 'name' => 'A']);
    $levelB = TournamentLevel::factory()->create(['tournament_id' => $tournament->id, 'name' => 'B']);

    // 4 A-level teams and 4 B-level teams
    Team::factory()->count(4)->create(['tournament_id' => $tournament->id, 'tournament_level_id' => $levelA->id]);
    Team::factory()->count(4)->create(['tournament_id' => $tournament->id, 'tournament_level_id' => $levelB->id]);
    $this->poolService->generatePools($tournament, 2);

    $this->poolService->autoAssignTeams($tournament);

    $tournament->load('pools.teams.level');
    foreach ($tournament->pools as $pool) {
        $levelCounts = $pool->teams->groupBy('tournament_level_id');
        // Each pool should have 2 A-level and 2 B-level teams
        expect($levelCounts)->each->toHaveCount(2);
    }
});

test('auto-assign clears previous assignments', function () {
    $tournament = Tournament::factory()->create();
    Team::factory()->count(4)->create(['tournament_id' => $tournament->id]);
    $pools = $this->poolService->generatePools($tournament, 2);

    // First assignment
    $this->poolService->autoAssignTeams($tournament);
    // Second assignment
    $this->poolService->autoAssignTeams($tournament);

    // Should still total 4 teams, not 8
    $totalTeams = $tournament->pools->sum(fn ($pool) => $pool->teams()->count());
    expect($totalTeams)->toBe(4);
});

test('auto-assign does nothing when no pools exist', function () {
    $tournament = Tournament::factory()->create();
    Team::factory()->count(4)->create(['tournament_id' => $tournament->id]);

    $this->poolService->autoAssignTeams($tournament);

    // No error, just nothing happens
    expect($tournament->pools)->toHaveCount(0);
});

test('generates round-robin matches for a pool', function () {
    $tournament = Tournament::factory()->create();
    $pool = Pool::factory()->create(['tournament_id' => $tournament->id]);
    $teams = Team::factory()->count(4)->create(['tournament_id' => $tournament->id]);
    $pool->teams()->attach($teams->pluck('id'));

    $this->poolService->generateRoundRobinMatches($pool);

    // 4 teams = 4*3/2 = 6 matches
    expect($tournament->matches()->where('pool_id', $pool->id)->count())->toBe(6);
});

test('round-robin matches cover all team pairs', function () {
    $tournament = Tournament::factory()->create();
    $pool = Pool::factory()->create(['tournament_id' => $tournament->id]);
    $teams = Team::factory()->count(3)->create(['tournament_id' => $tournament->id]);
    $pool->teams()->attach($teams->pluck('id'));

    $this->poolService->generateRoundRobinMatches($pool);

    $matches = $tournament->matches()->where('pool_id', $pool->id)->get();

    // 3 teams = 3 matches
    expect($matches)->toHaveCount(3);

    // Each team appears in exactly 2 matches
    foreach ($teams as $team) {
        $teamMatches = $matches->filter(fn ($m) => $m->home_team_id === $team->id || $m->away_team_id === $team->id);
        expect($teamMatches)->toHaveCount(2);
    }
});

test('round-robin matches have correct attributes', function () {
    $tournament = Tournament::factory()->create();
    $pool = Pool::factory()->create(['tournament_id' => $tournament->id]);
    $teams = Team::factory()->count(2)->create(['tournament_id' => $tournament->id]);
    $pool->teams()->attach($teams->pluck('id'));

    $this->poolService->generateRoundRobinMatches($pool);

    $match = $tournament->matches()->first();
    expect($match->round)->toBe(MatchRound::Pool);
    expect($match->status)->toBe(MatchStatus::Scheduled);
    expect($match->pool_id)->toBe($pool->id);
    expect($match->match_number)->toBe(1);
});

test('generates matches for all pools and removes old ones', function () {
    $tournament = Tournament::factory()->create();
    $pool1 = Pool::factory()->create(['tournament_id' => $tournament->id]);
    $pool2 = Pool::factory()->create(['tournament_id' => $tournament->id]);

    $teams1 = Team::factory()->count(3)->create(['tournament_id' => $tournament->id]);
    $teams2 = Team::factory()->count(3)->create(['tournament_id' => $tournament->id]);
    $pool1->teams()->attach($teams1->pluck('id'));
    $pool2->teams()->attach($teams2->pluck('id'));

    $this->poolService->generateAllRoundRobinMatches($tournament);

    // 3 matches per pool = 6 total
    expect($tournament->matches()->count())->toBe(6);

    // Regenerating should replace, not duplicate
    $this->poolService->generateAllRoundRobinMatches($tournament);
    expect($tournament->matches()->count())->toBe(6);
});

test('match numbers are sequential across pools', function () {
    $tournament = Tournament::factory()->create();
    $pool1 = Pool::factory()->create(['tournament_id' => $tournament->id]);
    $pool2 = Pool::factory()->create(['tournament_id' => $tournament->id]);

    $teams1 = Team::factory()->count(2)->create(['tournament_id' => $tournament->id]);
    $teams2 = Team::factory()->count(2)->create(['tournament_id' => $tournament->id]);
    $pool1->teams()->attach($teams1->pluck('id'));
    $pool2->teams()->attach($teams2->pluck('id'));

    $this->poolService->generateAllRoundRobinMatches($tournament);

    $matchNumbers = $tournament->matches()->orderBy('match_number')->pluck('match_number')->toArray();
    expect($matchNumbers)->toBe([1, 2]);
});
