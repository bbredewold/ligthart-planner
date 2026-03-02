<?php

use App\Filament\Resources\Tournaments\Pages\ManageTournamentCourts;
use App\Models\Court;
use App\Models\Tournament;
use App\Models\User;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

test('can render courts page', function () {
    $tournament = Tournament::factory()->create();

    livewire(ManageTournamentCourts::class, ['record' => $tournament->id])
        ->assertSuccessful();
});

test('can list courts', function () {
    $tournament = Tournament::factory()->create();
    $courts = Court::factory()->count(4)->create(['tournament_id' => $tournament->id]);

    livewire(ManageTournamentCourts::class, ['record' => $tournament->id])
        ->assertCanSeeTableRecords($courts);
});

test('can create court', function () {
    $tournament = Tournament::factory()->create();

    livewire(ManageTournamentCourts::class, ['record' => $tournament->id])
        ->callTableAction('create', data: [
            'name' => 'Veld 1',
        ])
        ->assertHasNoTableActionErrors();

    expect($tournament->courts()->where('name', 'Veld 1')->exists())->toBeTrue();
});

test('can edit court', function () {
    $tournament = Tournament::factory()->create();
    $court = Court::factory()->create([
        'tournament_id' => $tournament->id,
        'name' => 'Veld 1',
    ]);

    livewire(ManageTournamentCourts::class, ['record' => $tournament->id])
        ->callTableAction('edit', $court, data: [
            'name' => 'Hoofdveld',
        ])
        ->assertHasNoTableActionErrors();

    expect($court->fresh()->name)->toBe('Hoofdveld');
});

test('can delete court', function () {
    $tournament = Tournament::factory()->create();
    $court = Court::factory()->create(['tournament_id' => $tournament->id]);

    livewire(ManageTournamentCourts::class, ['record' => $tournament->id])
        ->callTableAction('delete', $court);

    expect(Court::find($court->id))->toBeNull();
});

test('can copy courts from another tournament', function () {
    $source = Tournament::factory()->create();
    Court::factory()->create(['tournament_id' => $source->id, 'name' => 'Veld A', 'sort_order' => 0]);
    Court::factory()->create(['tournament_id' => $source->id, 'name' => 'Veld B', 'sort_order' => 1]);

    $target = Tournament::factory()->create();

    livewire(ManageTournamentCourts::class, ['record' => $target->id])
        ->callTableAction('copyFromTournament', data: [
            'source_tournament_id' => $source->id,
        ]);

    expect($target->courts)->toHaveCount(2);
    expect($target->courts->pluck('name')->toArray())->toBe(['Veld A', 'Veld B']);
});
