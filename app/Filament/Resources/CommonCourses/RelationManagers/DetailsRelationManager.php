<?php

namespace App\Filament\Resources\CommonCourses\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DetailsRelationManager extends RelationManager
{
    protected static string $relationship = 'details';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('common_course_id')
                    ->numeric()
                    ->default(null),
                Textarea::make('overview')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('eligibility')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('admission_process')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('syllabus_overview')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('course_structure')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('career_overview')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('scope')
                    ->default(null)
                    ->columnSpanFull(),
                TextInput::make('average_duration')
                    ->default(null),
                TextInput::make('study_mode')
                    ->default(null),
                TextInput::make('meta_title')
                    ->default(null),
                Textarea::make('meta_description')
                    ->default(null)
                    ->columnSpanFull(),
                Textarea::make('educational_qualification')
                    ->default(null)
                    ->columnSpanFull(),
            ]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('common_course_id')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('overview')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('eligibility')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('admission_process')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('syllabus_overview')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('course_structure')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('career_overview')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('scope')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('average_duration')
                    ->placeholder('-'),
                TextEntry::make('study_mode')
                    ->placeholder('-'),
                TextEntry::make('meta_title')
                    ->placeholder('-'),
                TextEntry::make('meta_description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('educational_qualification')
                    ->placeholder('-')
                    ->columnSpanFull(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('overview')
            ->columns([
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('common_course_id')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('average_duration')
                    ->searchable(),
                TextColumn::make('study_mode')
                    ->searchable(),
                TextColumn::make('meta_title')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
