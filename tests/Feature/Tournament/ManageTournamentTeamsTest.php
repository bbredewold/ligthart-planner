<?php

use App\Filament\Resources\Tournaments\Pages\ManageTournamentTeams;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\TournamentLevel;
use App\Models\User;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

test('can render teams page', function () {
    $tournament = Tournament::factory()->create();

    livewire(ManageTournamentTeams::class, ['record' => $tournament->id])
        ->assertSuccessful();
});

test('can list teams', function () {
    $tournament = Tournament::factory()->create();
    $teams = Team::factory()->count(5)->create(['tournament_id' => $tournament->id]);

    livewire(ManageTournamentTeams::class, ['record' => $tournament->id])
        ->assertCanSeeTableRecords($teams);
});

test('can create team', function () {
    $tournament = Tournament::factory()->create();

    livewire(ManageTournamentTeams::class, ['record' => $tournament->id])
        ->callTableAction('create', data: [
            'name' => 'De Smashers',
            'contact_name' => 'Jan de Vries',
            'contact_email' => 'jan@example.com',
        ])
        ->assertHasNoTableActionErrors();

    expect($tournament->teams()->where('name', 'De Smashers')->exists())->toBeTrue();
});

test('can create team with level', function () {
    $tournament = Tournament::factory()->create();
    $level = TournamentLevel::factory()->create(['tournament_id' => $tournament->id, 'name' => 'A']);

    livewire(ManageTournamentTeams::class, ['record' => $tournament->id])
        ->callTableAction('create', data: [
            'name' => 'Team A1',
            'tournament_level_id' => $level->id,
        ])
        ->assertHasNoTableActionErrors();

    $team = $tournament->teams()->where('name', 'Team A1')->first();
    expect($team->tournament_level_id)->toBe($level->id);
});

test('can edit team', function () {
    $tournament = Tournament::factory()->create();
    $team = Team::factory()->create([
        'tournament_id' => $tournament->id,
        'name' => 'Oud Team',
    ]);

    livewire(ManageTournamentTeams::class, ['record' => $tournament->id])
        ->callTableAction('edit', $team, data: [
            'name' => 'Nieuw Team',
        ])
        ->assertHasNoTableActionErrors();

    expect($team->fresh()->name)->toBe('Nieuw Team');
});

test('can delete team', function () {
    $tournament = Tournament::factory()->create();
    $team = Team::factory()->create(['tournament_id' => $tournament->id]);

    livewire(ManageTournamentTeams::class, ['record' => $tournament->id])
        ->callTableAction('delete', $team);

    expect(Team::find($team->id))->toBeNull();
});

test('can search teams by name', function () {
    $tournament = Tournament::factory()->create();
    $team = Team::factory()->create(['tournament_id' => $tournament->id, 'name' => 'Uniek Team Naam']);
    Team::factory()->count(3)->create(['tournament_id' => $tournament->id]);

    livewire(ManageTournamentTeams::class, ['record' => $tournament->id])
        ->searchTable('Uniek Team')
        ->assertCanSeeTableRecords([$team])
        ->assertCountTableRecords(1);
});
