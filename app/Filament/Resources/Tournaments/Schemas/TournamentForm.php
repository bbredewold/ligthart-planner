<?php

namespace App\Filament\Resources\Tournaments\Schemas;

use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class TournamentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('tournament.section.info'))
                    ->schema([
                        Grid::make(2)->schema([
                            DatePicker::make('date')
                                ->label(__('tournament.field.date'))
                                ->required()
                                ->live()
                                ->afterStateUpdated(function (?string $state, Set $set, Get $get): void {
                                    $currentName = $get('name');
                                    $prefix = __('tournament.auto_name_prefix');
                                    if ($state && (empty($currentName) || str_starts_with($currentName, $prefix))) {
                                        $set('name', $prefix.Carbon::parse($state)->format('d-m-Y'));
                                    }
                                }),
                            TextInput::make('name')
                                ->label(__('tournament.field.name'))
                                ->required()
                                ->maxLength(255),
                            TimePicker::make('start_time')
                                ->label(__('tournament.field.start_time'))
                                ->required()
                                ->seconds(false),
                            TextInput::make('max_teams')
                                ->label(__('tournament.field.max_teams'))
                                ->numeric()
                                ->minValue(2)
                                ->nullable(),
                        ]),
                        Textarea::make('description')
                            ->label(__('tournament.field.description'))
                            ->rows(3),
                        Textarea::make('notes')
                            ->label(__('tournament.field.notes'))
                            ->rows(3),
                    ]),
                Section::make(__('tournament.section.match_settings'))
                    ->schema([
                        Grid::make(3)->schema([
                            TextInput::make('match_duration_minutes')
                                ->label(__('tournament.field.match_duration'))
                                ->numeric()
                                ->required()
                                ->default(15)
                                ->minValue(1),
                            TextInput::make('break_duration_minutes')
                                ->label(__('tournament.field.break_duration'))
                                ->numeric()
                                ->required()
                                ->default(5)
                                ->minValue(0),
                            TextInput::make('teams_advancing_per_pool')
                                ->label(__('tournament.field.teams_advancing'))
                                ->numeric()
                                ->required()
                                ->default(1)
                                ->minValue(1),
                        ]),
                    ]),
            ]);
    }
}
