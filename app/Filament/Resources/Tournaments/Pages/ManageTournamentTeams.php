<?php

namespace App\Filament\Resources\Tournaments\Pages;

use App\Filament\Resources\Tournaments\TournamentResource;
use App\Models\TournamentLevel;
use BackedEnum;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ManageTournamentTeams extends ManageRelatedRecords
{
    protected static string $resource = TournamentResource::class;

    protected static string $relationship = 'teams';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    public static function getNavigationLabel(): string
    {
        return __('tournament.page.teams');
    }

    public function getTitle(): string
    {
        return __('tournament.page.teams');
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('tournament.field.team_name'))
                    ->required()
                    ->maxLength(255),
                Select::make('tournament_level_id')
                    ->label(__('tournament.field.level'))
                    ->options(fn () => TournamentLevel::query()
                        ->where('tournament_id', $this->getOwnerRecord()->id)
                        ->pluck('name', 'id'))
                    ->nullable()
                    ->searchable(),
                TextInput::make('contact_name')
                    ->label(__('tournament.field.contact_name')),
                TextInput::make('contact_email')
                    ->label(__('tournament.field.email'))
                    ->email(),
                TextInput::make('contact_phone')
                    ->label(__('tournament.field.phone'))
                    ->tel(),
                Repeater::make('members')
                    ->label(__('tournament.field.members'))
                    ->relationship()
                    ->schema([
                        TextInput::make('name')
                            ->label(__('tournament.field.member_name'))
                            ->required(),
                    ])
                    ->defaultItems(0)
                    ->collapsible(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('tournament.field.team_name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('level.name')
                    ->label(__('tournament.field.level'))
                    ->sortable()
                    ->default('-'),
                TextColumn::make('contact_name')
                    ->label(__('tournament.field.contact'))
                    ->searchable(),
                TextColumn::make('members_count')
                    ->label(__('tournament.field.member_count'))
                    ->counts('members'),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label(__('tournament.action.add_team'))
                    ->before(function () {
                        $record = $this->getOwnerRecord();
                        $maxTeams = $record->max_teams;

                        if ($maxTeams !== null && $record->teams()->count() >= $maxTeams) {
                            Notification::make()
                                ->title(__('tournament.notification.max_teams_reached'))
                                ->body(__('tournament.notification.max_teams_body', ['max' => $maxTeams]))
                                ->danger()
                                ->send();

                            $this->halt();
                        }
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
