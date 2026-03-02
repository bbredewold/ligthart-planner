<?php

use App\Filament\Resources\Tournaments\Pages\ManageTournamentLevels;
use App\Models\Tournament;
use App\Models\TournamentLevel;
use App\Models\User;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

test('can render levels page', function () {
    $tournament = Tournament::factory()->create();

    livewire(ManageTournamentLevels::class, ['record' => $tournament->id])
        ->assertSuccessful();
});

test('can list levels', function () {
    $tournament = Tournament::factory()->create();
    $levels = TournamentLevel::factory()->count(3)->create(['tournament_id' => $tournament->id]);

    livewire(ManageTournamentLevels::class, ['record' => $tournament->id])
        ->assertCanSeeTableRecords($levels);
});

test('can create level', function () {
    $tournament = Tournament::factory()->create();

    livewire(ManageTournamentLevels::class, ['record' => $tournament->id])
        ->callTableAction('create', data: [
            'name' => 'Competitie',
        ])
        ->assertHasNoTableActionErrors();

    expect($tournament->levels()->where('name', 'Competitie')->exists())->toBeTrue();
});

test('can edit level', function () {
    $tournament = Tournament::factory()->create();
    $level = TournamentLevel::factory()->create([
        'tournament_id' => $tournament->id,
        'name' => 'A',
    ]);

    livewire(ManageTournamentLevels::class, ['record' => $tournament->id])
        ->callTableAction('edit', $level, data: [
            'name' => 'Recreant',
        ])
        ->assertHasNoTableActionErrors();

    expect($level->fresh()->name)->toBe('Recreant');
});

test('can delete level', function () {
    $tournament = Tournament::factory()->create();
    $level = TournamentLevel::factory()->create(['tournament_id' => $tournament->id]);

    livewire(ManageTournamentLevels::class, ['record' => $tournament->id])
        ->callTableAction('delete', $level);

    expect(TournamentLevel::find($level->id))->toBeNull();
});
