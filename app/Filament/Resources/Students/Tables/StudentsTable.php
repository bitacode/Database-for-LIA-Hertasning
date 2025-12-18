<?php

namespace App\Filament\Resources\Students\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;

class StudentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('registrant.name')
                ->label('Nama')
                ->searchable(),

                TextColumn::make('program.name')
                ->searchable(),
                
                TextColumn::make('level.name')
                ->searchable(),

                TextColumn::make('registrant.level')
                ->label('Jenjang')
                ->searchable(),

                TextColumn::make('status')
                ->badge()
                ->colors([
                    'success' => fn ($state) => $state == 1,
                    'danger'  => fn ($state) => $state == 0,
                ])
                ->formatStateUsing(fn ($state) => $state == 1 ? 'Aktif' : 'Nonaktif')
                ->searchable(),
            ])
            ->filters([
                TrashedFilter::make(),
                
                TernaryFilter::make('status')
                ->trueLabel('Aktif')
                ->falseLabel('Nonaktif'),

                SelectFilter::make('level')
                ->label('Jenjang')
                ->options([
                    'SD' => 'SD',
                    'SMP' => 'SMP',
                    'SMA' => 'SMA',
                    'Mahasiswa' => 'Mahasiswa',
                    'Lulus/Karyawan' => 'Lulus/Karyawan'
                ]),

                SelectFilter::make('program_id')
                ->label('Program')
                ->relationship('program', 'name'),
                
                SelectFilter::make('level_id')
                ->label('Level')
                ->relationship('level', 'name'),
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
