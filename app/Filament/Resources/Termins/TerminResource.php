<?php

namespace App\Filament\Resources\Termins;

use BackedEnum;
use App\Models\Termin;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use App\Filament\Resources\Termins\Pages\EditTermin;
use App\Filament\Resources\Termins\Pages\ListTermins;
use App\Filament\Resources\Termins\Pages\CreateTermin;
use App\Filament\Resources\Termins\Pages\ViewTermin;
use App\Filament\Resources\Termins\Schemas\TerminForm;
use App\Filament\Resources\Termins\Tables\TerminsTable;

class TerminResource extends Resource
{
    protected static ?string $model = Termin::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDateRange;

    // protected static ?string $recordTitleAttribute = 'Termin';

    public static function form(Schema $schema): Schema
    {
        return TerminForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TerminsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\StudentTerminsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTermins::route('/'),
            'create' => CreateTermin::route('/create'),
            'view' => ViewTermin::route('/{record}'),
            'edit' => EditTermin::route('/{record}/edit'),
        ];
    }
}
