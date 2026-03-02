<?php

use App\Enums\TournamentStatus;
use App\Models\Court;
use App\Models\Pool;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Tournament;
use App\Models\TournamentLevel;
use App\Models\TournamentMatch;

test('tournament auto-generates slug on creation', function () {
    $tournament = Tournament::factory()->create(['name' => 'Voorjaars Toernooi 2026']);

    expect($tournament->slug)->toBe('voorjaars-toernooi-2026');
});

test('tournament auto-generates registration token on creation', function () {
    $tournament = Tournament::factory()->create();

    expect($tournament->registration_token)->not->toBeNull();
    expect(strlen($tournament->registration_token))->toBe(36);
});

test('tournament casts status to enum', function () {
    $tournament = Tournament::factory()->create();

    expect($tournament->status)->toBeInstanceOf(TournamentStatus::class);
    expect($tournament->status)->toBe(TournamentStatus::Draft);
});

test('tournament has many levels', function () {
    $tournament = Tournament::factory()->create();
    TournamentLevel::factory()->count(3)->create(['tournament_id' => $tournament->id]);

    expect($tournament->levels)->toHaveCount(3);
});

test('tournament has many courts', function () {
    $tournament = Tournament::factory()->create();
    Court::factory()->count(4)->create(['tournament_id' => $tournament->id]);

    expect($tournament->courts)->toHaveCount(4);
});

test('tournament has many teams', function () {
    $tournament = Tournament::factory()->create();
    Team::factory()->count(8)->create(['tournament_id' => $tournament->id]);

    expect($tournament->teams)->toHaveCount(8);
});

test('tournament has many pools', function () {
    $tournament = Tournament::factory()->create();
    Pool::factory()->count(2)->create(['tournament_id' => $tournament->id]);

    expect($tournament->pools)->toHaveCount(2);
});

test('team belongs to tournament level', function () {
    $tournament = Tournament::factory()->create();
    $level = TournamentLevel::factory()->create(['tournament_id' => $tournament->id]);
    $team = Team::factory()->create([
        'tournament_id' => $tournament->id,
        'tournament_level_id' => $level->id,
    ]);

    expect($team->level->id)->toBe($level->id);
});

test('team has many members', function () {
    $team = Team::factory()->create();
    TeamMember::factory()->count(6)->create(['team_id' => $team->id]);

    expect($team->members)->toHaveCount(6);
});

test('pool belongs to many teams', function () {
    $tournament = Tournament::factory()->create();
    $pool = Pool::factory()->create(['tournament_id' => $tournament->id]);
    $teams = Team::factory()->count(4)->create(['tournament_id' => $tournament->id]);

    $pool->teams()->attach($teams->pluck('id'));

    expect($pool->teams)->toHaveCount(4);
});

test('tournament match auto-generates score token', function () {
    $tournament = Tournament::factory()->create();
    $teams = Team::factory()->count(2)->create(['tournament_id' => $tournament->id]);

    $match = TournamentMatch::factory()->create([
        'tournament_id' => $tournament->id,
        'home_team_id' => $teams[0]->id,
        'away_team_id' => $teams[1]->id,
    ]);

    expect($match->score_token)->not->toBeNull();
    expect(strlen($match->score_token))->toBe(36);
});

test('deleting tournament cascades to related models', function () {
    $tournament = Tournament::factory()->create();
    TournamentLevel::factory()->create(['tournament_id' => $tournament->id]);
    Court::factory()->create(['tournament_id' => $tournament->id]);
    Team::factory()->create(['tournament_id' => $tournament->id]);
    Pool::factory()->create(['tournament_id' => $tournament->id]);

    $tournament->delete();

    expect(TournamentLevel::count())->toBe(0);
    expect(Court::count())->toBe(0);
    expect(Team::count())->toBe(0);
    expect(Pool::count())->toBe(0);
});
