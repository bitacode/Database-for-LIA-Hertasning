<?php

namespace App\Filament\Resources\Termins\RelationManagers;

use App\Models\Student;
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

class StudentTerminsRelationManager extends RelationManager
{
    protected static string $relationship = 'student_termins';

    protected static ?string $title = 'Students List';
    
    protected static ?string $recordTitleAttribute = 'record_title';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('student_id')
                ->label('Siswa')
                ->relationship('student', 'id',
                    modifyQueryUsing: function(Builder $query, $livewire) {
                        $record = $livewire->ownerRecord;

                        if ($record) {
                                $query->whereNotIn('id', function ($q) use ($record) {
                                $q->select('student_id')
                                ->from('student_termins')
                                ->whereNotNull('student_id');
                            });
                        }

                        $query->where('status', true);
                        
                        return $query;

                    })
                ->preload()
                ->required()
                ->live()
                ->getOptionLabelFromRecordUsing(fn (Student $record) => $record->registrant?->name),
                
                Select::make('student_id')
                ->label('Level')
                ->relationship('student', 'id')
                ->preload()
                ->live()
                ->disabled()
                ->getOptionLabelFromRecordUsing(fn (Student $record) => $record->level?->name),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('student_id')
            ->columns([
                TextColumn::make('student.registrant.name')
                    ->label('Nama')
                    ->searchable(),

                TextColumn::make('student.status')
                    ->label('Status')
                    ->badge()
                    ->colors([
                        'success' => fn ($state) => $state == 1,
                        'danger'  => fn ($state) => $state == 0,
                    ])
                ->formatStateUsing(fn ($state) => $state == 1 ? 'Aktif' : 'Nonaktif')
                ->searchable(),

                TextColumn::make('student.student_scores.score')
                    ->label('Nilai Kumulatif')
                    ->searchable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->headerActions([
                CreateAction::make()->label('Tambah Siswa'),
                // AssociateAction::make(),
            ])
            ->recordActions([
                EditAction::make()
                ->modalHeading(fn ($record) => "Edit {$record->record_title}"),
                // DissociateAction::make(),
                DeleteAction::make()
                ->modalHeading(fn ($record) => "Delete {$record->record_title}?"),
                // ForceDeleteAction::make(),
                RestoreAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // DissociateBulkAction::make(),
                    DeleteBulkAction::make()
                    ->modalHeading("Delete selected students?"),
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
