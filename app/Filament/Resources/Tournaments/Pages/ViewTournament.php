<?php

namespace App\Filament\Resources\Tournaments\Pages;

use App\Filament\Resources\Tournaments\TournamentResource;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewTournament extends ViewRecord
{
    protected static string $resource = TournamentResource::class;

    public static function getNavigationLabel(): string
    {
        return __('tournament.page.overview');
    }

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEye;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
