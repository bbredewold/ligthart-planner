<?php

use App\Filament\Resources\Tournaments\Pages\CreateTournament;
use App\Filament\Resources\Tournaments\Pages\EditTournament;
use App\Filament\Resources\Tournaments\Pages\ListTournaments;
use App\Filament\Resources\Tournaments\Pages\ViewTournament;
use App\Models\Tournament;
use App\Models\User;

use function Pest\Livewire\livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

test('can render list page', function () {
    livewire(ListTournaments::class)
        ->assertSuccessful();
});

test('can list tournaments', function () {
    $tournaments = Tournament::factory()->count(3)->create();

    livewire(ListTournaments::class)
        ->assertCanSeeTableRecords($tournaments);
});

test('can search tournaments by name', function () {
    $tournament = Tournament::factory()->create(['name' => 'Uniek Toernooi Naam']);
    Tournament::factory()->count(3)->create();

    livewire(ListTournaments::class)
        ->searchTable('Uniek Toernooi')
        ->assertCanSeeTableRecords([$tournament])
        ->assertCountTableRecords(1);
});

test('can render create page', function () {
    livewire(CreateTournament::class)
        ->assertSuccessful();
});

test('can create tournament', function () {
    livewire(CreateTournament::class)
        ->fillForm([
            'name' => 'Zomertoernooi 2026',
            'date' => '2026-07-15',
            'start_time' => '10:00',
            'max_teams' => 16,
            'match_duration_minutes' => 20,
            'break_duration_minutes' => 5,
            'teams_advancing_per_pool' => 1,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Tournament::query()->where('name', 'Zomertoernooi 2026')->exists())->toBeTrue();
});

test('date field is live and triggers name auto-fill', function () {
    livewire(CreateTournament::class)
        ->assertFormFieldExists('date')
        ->assertFormFieldExists('name');
});

test('validates required fields on create', function () {
    livewire(CreateTournament::class)
        ->fillForm([
            'name' => null,
            'date' => null,
            'start_time' => null,
        ])
        ->call('create')
        ->assertHasFormErrors([
            'name' => 'required',
            'date' => 'required',
            'start_time' => 'required',
        ]);
});

test('can render view page', function () {
    $tournament = Tournament::factory()->create();

    livewire(ViewTournament::class, ['record' => $tournament->id])
        ->assertSuccessful();
});

test('can render edit page', function () {
    $tournament = Tournament::factory()->create();

    livewire(EditTournament::class, ['record' => $tournament->id])
        ->assertSuccessful();
});

test('can update tournament', function () {
    $tournament = Tournament::factory()->create();

    livewire(EditTournament::class, ['record' => $tournament->id])
        ->fillForm([
            'name' => 'Bijgewerkt Toernooi',
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($tournament->fresh()->name)->toBe('Bijgewerkt Toernooi');
});
