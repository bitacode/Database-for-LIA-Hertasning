<?php

namespace App\Filament\Resources\Registrants;

use BackedEnum;
use App\Models\Registrant;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Model;
use App\Filament\Resources\Registrants\Pages\EditRegistrant;
use App\Filament\Resources\Registrants\Pages\ListRegistrants;
use App\Filament\Resources\Registrants\Pages\CreateRegistrant;
use App\Filament\Resources\Registrants\Schemas\RegistrantForm;
use App\Filament\Resources\Registrants\Tables\RegistrantsTable;

class RegistrantResource extends Resource
{
    protected static ?string $model = Registrant::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return RegistrantForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RegistrantsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRegistrants::route('/'),
            'create' => CreateRegistrant::route('/create'),
            'edit' => EditRegistrant::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name'];
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            'Program' => $record->program->name,
        ];
    }
}
