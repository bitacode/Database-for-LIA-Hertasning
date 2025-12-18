<?php

namespace App\Filament\Resources\Students\RelationManagers;

use App\Models\Student;
use App\Models\Termin;
use Filament\Tables\Table;
use Filament\Schemas\Schema;
use Filament\Actions\EditAction;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\Select;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\DissociateBulkAction;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Actions\ForceDeleteBulkAction;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;

class StudentScoresRelationManager extends RelationManager
{
    protected static string $relationship = 'student_scores';

    protected static ?string $title = 'Score List';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('termin_id')
                ->label('Termin')
                ->relationship('termin',  'id')
                ->preload()
                ->required()
                ->live()
                ->getOptionLabelFromRecordUsing(fn (Termin $record) => $record->name),

                Select::make('termin_id')
                ->label('Periode')
                ->relationship('termin', 'id')
                ->preload()
                ->live()
                ->disabled()
                ->getOptionLabelFromRecordUsing(fn (Termin $record) => $record->start),


                Fieldset::make('Nilai Mid')
                ->schema([
                    TextInput::make('mid_listening_score')
                    ->label('Listening')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(100),

                    TextInput::make('mid_vocabulary_score')
                    ->label('Vocabulary')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(100),

                    TextInput::make('mid_grammar_score')
                    ->label('Grammar')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(100),

                    TextInput::make('mid_writing_score')
                    ->label('Writing')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(100),

                    TextInput::make('mid_overall_score')
                    ->label('Overall')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(100)
                    ->required(),
                ]),

                Fieldset::make('Nilai Promotion')
                ->schema([
                    TextInput::make('pmt_speaking_score')
                    ->label('Speaking')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(100),

                    TextInput::make('pmt_listening_score')
                    ->label('Listening')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(100),

                    TextInput::make('pmt_vocabulary_score')
                    ->label('Vocabulary')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(100),

                    TextInput::make('pmt_grammar_score')
                    ->label('Grammar')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(100),

                    TextInput::make('pmt_writing_score')
                    ->label('Writing')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(100),

                    TextInput::make('pmt_overall_score')
                    ->label('Overall')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(100)
                    ->required(),
                ]),

                TextInput::make('ptc_score')
                ->label('Nilai Partisipasi')
                ->numeric()
                ->minValue(1)
                ->maxValue(100),

                TextInput::make('fm_score')
                ->label('Nilai FM')
                ->numeric()
                ->minValue(1)
                ->maxValue(100),

                TextInput::make('att_score')
                ->label('Nilai Kehadiran')
                ->numeric()
                ->minValue(1)
                ->maxValue(100),

                TextInput::make('score')
                ->label('Nilai Keseluruhan')
                ->numeric()
                ->minValue(1)
                ->maxValue(100)
                ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('student_id')
            ->columns([
                TextColumn::make('termin.name')
                    ->label('Termin')
                    ->searchable(),

                TextColumn::make('termin.start')
                    ->label('Periode')
                    ->searchable(),

                TextColumn::make('mid_overall_score')
                    ->label('Mid')
                    ->searchable(),

                TextColumn::make('pmt_overall_score')
                    ->label('Promotion')
                    ->searchable(),

                TextColumn::make('score')
                    ->label('Kumulatif')
                    ->searchable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Nilai'),
                // AssociateAction::make(),
            ])
            ->recordActions([
                EditAction::make()
                ->modalHeading(),
                // DissociateAction::make(),
                DeleteAction::make()
                ->modalHeading(),
                // ForceDeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // DissociateBulkAction::make(),
                    DeleteBulkAction::make()
                    ->modalHeading(),
                    // ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withoutGlobalScopes([
                    SoftDeletingScope::class,
                ]));
    }
}
