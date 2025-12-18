<?php

namespace App\Filament\Resources\Registrants\Tables;

use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;

class RegistrantsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                ->label('Nama')
                ->searchable(),

                TextColumn::make('program.name')
                ->searchable(),

                TextColumn::make('level')
                ->label('Jenjang')
                ->searchable(),

                TextColumn::make('registration_date')
                ->label('Tanggal Registrasi')
                ->searchable(),
            ])
            ->filters([
                TrashedFilter::make(),

                SelectFilter::make('program_id')
                ->label('Program')
                ->relationship('program', 'name'),

                SelectFilter::make('level')
                ->label('Jenjang')
                ->options([
                    'SD' => 'SD',
                    'SMP' => 'SMP',
                    'SMA' => 'SMA',
                    'Mahasiswa' => 'Mahasiswa',
                    'Lulus/Karyawan' => 'Lulus/Karyawan'
                ])
                
            ])
            ->recordActions([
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
