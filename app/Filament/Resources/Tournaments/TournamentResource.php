<?php

namespace App\Filament\Resources\Tournaments;

use App\Filament\Resources\Tournaments\Pages\CreateTournament;
use App\Filament\Resources\Tournaments\Pages\EditTournament;
use App\Filament\Resources\Tournaments\Pages\ListTournaments;
use App\Filament\Resources\Tournaments\Pages\ManageTournamentCourts;
use App\Filament\Resources\Tournaments\Pages\ManageTournamentLevels;
use App\Filament\Resources\Tournaments\Pages\ManageTournamentPools;
use App\Filament\Resources\Tournaments\Pages\ManageTournamentSchedule;
use App\Filament\Resources\Tournaments\Pages\ManageTournamentTeams;
use App\Filament\Resources\Tournaments\Pages\ViewTournament;
use App\Filament\Resources\Tournaments\Schemas\TournamentForm;
use App\Filament\Resources\Tournaments\Schemas\TournamentInfolist;
use App\Filament\Resources\Tournaments\Tables\TournamentsTable;
use App\Models\Tournament;
use BackedEnum;
use Filament\Resources\Pages\Page;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TournamentResource extends Resource
{
    protected static ?string $model = Tournament::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTrophy;

    protected static ?string $navigationLabel = null;

    protected static ?string $modelLabel = null;

    protected static ?string $pluralModelLabel = null;

    public static function getNavigationLabel(): string
    {
        return __('tournament.resource.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('tournament.resource.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('tournament.resource.plural_model_label');
    }

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return TournamentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return TournamentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TournamentsTable::configure($table);
    }

    public static function getRecordSubNavigation(Page $page): array
    {
        return $page->generateNavigationItems([
            ViewTournament::class,
            EditTournament::class,
            ManageTournamentLevels::class,
            ManageTournamentCourts::class,
            ManageTournamentTeams::class,
            ManageTournamentPools::class,
            ManageTournamentSchedule::class,
        ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTournaments::route('/'),
            'create' => CreateTournament::route('/create'),
            'view' => ViewTournament::route('/{record}'),
            'edit' => EditTournament::route('/{record}/edit'),
            'levels' => ManageTournamentLevels::route('/{record}/levels'),
            'courts' => ManageTournamentCourts::route('/{record}/courts'),
            'teams' => ManageTournamentTeams::route('/{record}/teams'),
            'pools' => ManageTournamentPools::route('/{record}/pools'),
            'schedule' => ManageTournamentSchedule::route('/{record}/schedule'),
        ];
    }
}
