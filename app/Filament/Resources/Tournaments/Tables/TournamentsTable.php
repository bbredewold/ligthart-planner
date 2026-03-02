<?php

namespace App\Filament\Resources\Tournaments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TournamentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('tournament.field.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('date')
                    ->label(__('tournament.field.date'))
                    ->date('d-m-Y')
                    ->sortable(),
                TextColumn::make('start_time')
                    ->label(__('tournament.field.start_time'))
                    ->time('H:i'),
                TextColumn::make('teams_count')
                    ->label(__('tournament.field.teams'))
                    ->counts('teams')
                    ->sortable(),
                TextColumn::make('status')
                    ->label(__('tournament.field.status'))
                    ->badge(),
            ])
            ->defaultSort('date', 'desc')
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
