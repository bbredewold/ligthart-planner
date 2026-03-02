<?php

namespace App\Filament\Resources\Tournaments\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TournamentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('tournament.section.info'))
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('name')
                                ->label(__('tournament.field.name')),
                            TextEntry::make('date')
                                ->label(__('tournament.field.date'))
                                ->date('d-m-Y'),
                            TextEntry::make('start_time')
                                ->label(__('tournament.field.start_time'))
                                ->time('H:i'),
                            TextEntry::make('max_teams')
                                ->label(__('tournament.field.max_teams'))
                                ->default('-'),
                            TextEntry::make('status')
                                ->label(__('tournament.field.status'))
                                ->badge(),
                            TextEntry::make('teams_count')
                                ->label(__('tournament.field.teams_count'))
                                ->state(fn ($record) => $record->teams()->count()),
                        ]),
                        TextEntry::make('description')
                            ->label(__('tournament.field.description'))
                            ->default('-'),
                        TextEntry::make('notes')
                            ->label(__('tournament.field.notes'))
                            ->default('-'),
                    ]),
                Section::make(__('tournament.section.match_settings'))
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('match_duration_minutes')
                                ->label(__('tournament.field.match_duration_short'))
                                ->suffix(' min'),
                            TextEntry::make('break_duration_minutes')
                                ->label(__('tournament.field.break_duration_short'))
                                ->suffix(' min'),
                            TextEntry::make('teams_advancing_per_pool')
                                ->label(__('tournament.field.teams_advancing')),
                        ]),
                    ]),
            ]);
    }
}
