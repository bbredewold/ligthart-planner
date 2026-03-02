<?php

namespace App\Filament\Resources\Tournaments\Pages;

use App\Enums\MatchRound;
use App\Filament\Resources\Tournaments\TournamentResource;
use App\Services\ScheduleService;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ManageTournamentSchedule extends ManageRelatedRecords
{
    protected static string $resource = TournamentResource::class;

    protected static string $relationship = 'matches';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    public static function getNavigationLabel(): string
    {
        return __('tournament.page.schedule');
    }

    public function getTitle(): string
    {
        return __('tournament.page.schedule');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('court_id')
                    ->label(__('tournament.field.court'))
                    ->options(fn () => $this->getOwnerRecord()->courts()->pluck('name', 'id'))
                    ->nullable(),
                DateTimePicker::make('scheduled_at')
                    ->label(__('tournament.field.scheduled_at'))
                    ->nullable(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->where('round', MatchRound::Pool))
            ->defaultSort('match_number')
            ->columns([
                TextColumn::make('match_number')
                    ->label(__('tournament.field.match_number'))
                    ->sortable(),
                TextColumn::make('pool.name')
                    ->label(__('tournament.field.pool'))
                    ->sortable(),
                TextColumn::make('homeTeam.name')
                    ->label(__('tournament.field.home_team'))
                    ->searchable(),
                TextColumn::make('awayTeam.name')
                    ->label(__('tournament.field.away_team'))
                    ->searchable(),
                TextColumn::make('court.name')
                    ->label(__('tournament.field.court'))
                    ->sortable()
                    ->placeholder('-'),
                TextColumn::make('scheduled_at')
                    ->label(__('tournament.field.scheduled_at'))
                    ->dateTime('H:i')
                    ->sortable()
                    ->placeholder('-'),
                TextColumn::make('status')
                    ->label(__('tournament.field.status'))
                    ->badge(),
            ])
            ->headerActions([
                Action::make('generateSchedule')
                    ->label(__('tournament.action.generate_schedule'))
                    ->icon(Heroicon::OutlinedSparkles)
                    ->requiresConfirmation()
                    ->modalDescription(__('tournament.modal.generate_schedule'))
                    ->action(function (): void {
                        $tournament = $this->getOwnerRecord();
                        $scheduleService = app(ScheduleService::class);

                        if ($tournament->courts()->doesntExist()) {
                            Notification::make()
                                ->title(__('tournament.notification.no_courts'))
                                ->warning()
                                ->send();

                            return;
                        }

                        // Clear existing schedule first
                        $scheduleService->clearSchedule($tournament);

                        $count = $scheduleService->generateSchedule($tournament);

                        if ($count === 0) {
                            Notification::make()
                                ->title(__('tournament.notification.no_matches'))
                                ->warning()
                                ->send();

                            return;
                        }

                        Notification::make()
                            ->title(__('tournament.notification.schedule_created', ['count' => $count]))
                            ->success()
                            ->send();
                    })
                    ->visible(fn () => $this->getOwnerRecord()->matches()->where('round', MatchRound::Pool)->exists()
                        && $this->getOwnerRecord()->courts()->exists()),
                Action::make('clearSchedule')
                    ->label(__('tournament.action.clear_schedule'))
                    ->icon(Heroicon::OutlinedTrash)
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalDescription(__('tournament.modal.clear_schedule'))
                    ->action(function (): void {
                        $tournament = $this->getOwnerRecord();
                        $scheduleService = app(ScheduleService::class);

                        $scheduleService->clearSchedule($tournament);

                        Notification::make()
                            ->title(__('tournament.notification.schedule_cleared'))
                            ->success()
                            ->send();
                    })
                    ->visible(fn () => $this->getOwnerRecord()->matches()
                        ->where('round', MatchRound::Pool)
                        ->whereNotNull('scheduled_at')
                        ->exists()),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
