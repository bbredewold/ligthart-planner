<?php

namespace App\Filament\Resources\Tournaments\Pages;

use App\Filament\Resources\Tournaments\TournamentResource;
use App\Services\PoolService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ManageTournamentPools extends ManageRelatedRecords
{
    protected static string $resource = TournamentResource::class;

    protected static string $relationship = 'pools';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleGroup;

    public static function getNavigationLabel(): string
    {
        return __('tournament.page.pools');
    }

    public function getTitle(): string
    {
        return __('tournament.page.pools');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('tournament.field.name'))
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('name')
                    ->label(__('tournament.field.name'))
                    ->searchable(),
                TextColumn::make('teams_count')
                    ->label(__('tournament.field.teams'))
                    ->counts('teams'),
                TextColumn::make('matches_count')
                    ->label(__('tournament.field.matches'))
                    ->counts('matches'),
                TextColumn::make('teams.name')
                    ->label(__('tournament.field.team_assignment'))
                    ->listWithLineBreaks()
                    ->limitList(5)
                    ->expandableLimitedList(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label(__('tournament.action.add_pool')),
                Action::make('generatePools')
                    ->label(__('tournament.action.generate_pools'))
                    ->icon(Heroicon::OutlinedSparkles)
                    ->schema([
                        TextInput::make('number_of_pools')
                            ->label(__('tournament.field.number_of_pools'))
                            ->numeric()
                            ->required()
                            ->minValue(2)
                            ->default(fn () => max(2, (int) ceil($this->getOwnerRecord()->teams()->count() / 4))),
                    ])
                    ->requiresConfirmation()
                    ->modalDescription(__('tournament.modal.generate_pools'))
                    ->action(function (array $data): void {
                        $tournament = $this->getOwnerRecord();
                        $poolService = app(PoolService::class);

                        // Remove existing pools and their matches
                        $tournament->pools()->each(function ($pool) {
                            $pool->teams()->detach();
                            $pool->matches()->delete();
                            $pool->delete();
                        });

                        $poolService->generatePools($tournament, (int) $data['number_of_pools']);

                        Notification::make()
                            ->title(__('tournament.notification.pools_created', ['count' => $data['number_of_pools']]))
                            ->success()
                            ->send();
                    }),
                Action::make('autoAssignTeams')
                    ->label(__('tournament.action.assign_teams'))
                    ->icon(Heroicon::OutlinedArrowsRightLeft)
                    ->requiresConfirmation()
                    ->modalDescription(__('tournament.modal.assign_teams'))
                    ->action(function (): void {
                        $tournament = $this->getOwnerRecord();
                        $poolService = app(PoolService::class);

                        $poolService->autoAssignTeams($tournament);

                        Notification::make()
                            ->title(__('tournament.notification.teams_assigned'))
                            ->success()
                            ->send();
                    })
                    ->visible(fn () => $this->getOwnerRecord()->pools()->exists()),
                Action::make('generateMatches')
                    ->label(__('tournament.action.generate_matches'))
                    ->icon(Heroicon::OutlinedCalendarDays)
                    ->requiresConfirmation()
                    ->modalDescription(__('tournament.modal.generate_matches'))
                    ->action(function (): void {
                        $tournament = $this->getOwnerRecord();
                        $poolService = app(PoolService::class);

                        $poolService->generateAllRoundRobinMatches($tournament);

                        $matchCount = $tournament->matches()->where('round', 'pool')->count();

                        Notification::make()
                            ->title(__('tournament.notification.matches_created', ['count' => $matchCount]))
                            ->success()
                            ->send();
                    })
                    ->visible(fn () => $this->getOwnerRecord()->pools()->has('teams')->exists()),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
