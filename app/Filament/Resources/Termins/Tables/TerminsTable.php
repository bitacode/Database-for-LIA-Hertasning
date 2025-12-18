<?php

namespace App\Filament\Resources\Termins\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;

class TerminsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                ->label('Termin'),

                TextColumn::make('start')
                ->label('Periode'),

                TextColumn::make('status')
                ->badge()
                ->colors([
                    'success' => fn ($state) => $state == 1,
                    'danger'  => fn ($state) => $state == 0,
                ])
                ->formatStateUsing(fn ($state) => $state == 1 ? 'On-going' : 'End'),
            ])
            ->filters([
                TrashedFilter::make(),

                SelectFilter::make('name')
                ->label('Termin')
                ->options([
                    'Q1' => 'Q1',
                    'Q2' => 'Q2',
                    'Q3' => 'Q3',
                    'Q4' => 'Q4'
                ]),

                TernaryFilter::make('status')
                ->trueLabel('On-going')
                ->falseLabel('End')

            ])
            ->recordActions([
                ViewAction::make()->label('Lihat'),
                EditAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make()
                ]),
            ]);
    }
}
