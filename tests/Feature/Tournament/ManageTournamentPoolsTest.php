<?php

use App\Filament\Resources\Tournaments\Pages\ManageTournamentPools;
use App\Models\Pool;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

test('can render pools page', function () {
    $tournament = Tournament::factory()->create();

    livewire(ManageTournamentPools::class, ['record' => $tournament->id])
        ->assertSuccessful();
});

test('can list pools', function () {
    $tournament = Tournament::factory()->create();
    $pools = Pool::factory()->count(3)->create(['tournament_id' => $tournament->id]);

    livewire(ManageTournamentPools::class, ['record' => $tournament->id])
        ->assertCanSeeTableRecords($pools);
});

test('can create pool', function () {
    $tournament = Tournament::factory()->create();

    livewire(ManageTournamentPools::class, ['record' => $tournament->id])
        ->callTableAction('create', data: [
            'name' => 'Poule X',
        ])
        ->assertHasNoTableActionErrors();

    expect($tournament->pools()->where('name', 'Poule X')->exists())->toBeTrue();
});

test('can edit pool', function () {
    $tournament = Tournament::factory()->create();
    $pool = Pool::factory()->create([
        'tournament_id' => $tournament->id,
        'name' => 'Poule A',
    ]);

    livewire(ManageTournamentPools::class, ['record' => $tournament->id])
        ->callTableAction('edit', $pool, data: [
            'name' => 'Poule Z',
        ])
        ->assertHasNoTableActionErrors();

    expect($pool->fresh()->name)->toBe('Poule Z');
});

test('can delete pool', function () {
    $tournament = Tournament::factory()->create();
    $pool = Pool::factory()->create(['tournament_id' => $tournament->id]);

    livewire(ManageTournamentPools::class, ['record' => $tournament->id])
        ->callTableAction('delete', $pool);

    expect(Pool::find($pool->id))->toBeNull();
});

test('can generate pools via header action', function () {
    $tournament = Tournament::factory()->create();
    Team::factory()->count(8)->create(['tournament_id' => $tournament->id]);

    livewire(ManageTournamentPools::class, ['record' => $tournament->id])
        ->callTableAction('generatePools', data: [
            'number_of_pools' => 2,
        ]);

    expect($tournament->pools()->count())->toBe(2);
    expect($tournament->pools()->pluck('name')->toArray())->toBe(['Poule A', 'Poule B']);
});

test('can auto-assign teams via header action', function () {
    $tournament = Tournament::factory()->create();
    Team::factory()->count(6)->create(['tournament_id' => $tournament->id]);
    Pool::factory()->count(2)->create(['tournament_id' => $tournament->id]);

    livewire(ManageTournamentPools::class, ['record' => $tournament->id])
        ->callTableAction('autoAssignTeams');

    $totalAssigned = $tournament->pools->sum(fn ($pool) => $pool->teams()->count());
    expect($totalAssigned)->toBe(6);
});

test('can generate matches via header action', function () {
    $tournament = Tournament::factory()->create();
    $pool = Pool::factory()->create(['tournament_id' => $tournament->id]);
    $teams = Team::factory()->count(3)->create(['tournament_id' => $tournament->id]);
    $pool->teams()->attach($teams->pluck('id'));

    livewire(ManageTournamentPools::class, ['record' => $tournament->id])
        ->callTableAction('generateMatches');

    // 3 teams = 3 round-robin matches
    expect($tournament->matches()->count())->toBe(3);
});
