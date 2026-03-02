<?php

namespace App\Filament\Resources\Tournaments\Pages;

use App\Filament\Resources\Tournaments\TournamentResource;
use App\Models\Tournament;
use BackedEnum;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ManageTournamentCourts extends ManageRelatedRecords
{
    protected static string $resource = TournamentResource::class;

    protected static string $relationship = 'courts';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    public static function getNavigationLabel(): string
    {
        return __('tournament.page.courts');
    }

    public function getTitle(): string
    {
        return __('tournament.page.courts');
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
            ])
            ->headerActions([
                CreateAction::make()
                    ->label(__('tournament.action.add_court')),
                \Filament\Actions\Action::make('copyFromTournament')
                    ->label(__('tournament.action.copy_from_tournament'))
                    ->icon(Heroicon::OutlinedDocumentDuplicate)
                    ->schema([
                        Select::make('source_tournament_id')
                            ->label(__('tournament.field.source_tournament'))
                            ->options(fn () => Tournament::query()
                                ->where('id', '!=', $this->getOwnerRecord()->id)
                                ->has('courts')
                                ->pluck('name', 'id'))
                            ->required()
                            ->searchable(),
                    ])
                    ->action(function (array $data): void {
                        $sourceTournament = Tournament::findOrFail($data['source_tournament_id']);
                        $ownerRecord = $this->getOwnerRecord();

                        foreach ($sourceTournament->courts as $court) {
                            $ownerRecord->courts()->create([
                                'name' => $court->name,
                                'sort_order' => $court->sort_order,
                            ]);
                        }
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
