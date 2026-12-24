<?php

namespace App\Filament\Resources\CommonUniversities\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class ReviewsRelationManager extends RelationManager
{
    protected static string $relationship = 'reviewsForAdmin';

    protected static ?string $title = 'Student Reviews';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Student Review Details')
                ->schema([
                    TextInput::make('student_name')
                        ->label('Student Name')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('program')
                        ->label('Program')
                        ->maxLength(255),

                    TextInput::make('rating')
                        ->label('Rating')
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(5)
                        ->required(),

                    FileUpload::make('student_image')
                        ->label('Student Image')
                        ->image()
                        ->disk('public')
                        ->directory('common-universities/reviews')
                        ->visibility('public')
                        ->imageEditor()
                        ->maxSize(2048),

                    Textarea::make('review')
                        ->label('Review Content')
                        ->rows(5)
                        ->required()
                        ->columnSpanFull(),
                ])
                ->columns(2),

            Section::make('Publishing Settings')
                ->schema([
                    Toggle::make('status')
                        ->label('Active')
                        ->default(true)
                        ->required(),

                    TextInput::make('sort_order')
                        ->label('Display Order')
                        ->numeric()
                        ->default(0)
                        ->required(),
                ])
                ->columns(2),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('student_name')
            ->columns([
                // ImageColumn::make('student_image')
                //     ->label('Student')
                //     ->disk('public')
                //     ->circular(),

                ImageColumn::make('student_image')
                    ->label('Student')
                    ->getStateUsing(
                        fn($record) => filled($record->student_image)
                            ? (
                                str_starts_with($record->student_image, 'http://') ||
                                str_starts_with($record->student_image, 'https://')
                                ? $record->student_image
                                : (
                                    str_starts_with($record->student_image, 'img/') ||
                                    str_starts_with($record->student_image, 'storage/')
                                    ? asset($record->student_image)
                                    : asset('storage/' . ltrim($record->student_image, '/'))
                                )
                            )
                            : null
                    )
                    ->circular()
                    ->height(50)
                    ->width(50),

                TextColumn::make('student_name')
                    ->label('Student Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('program')
                    ->label('Program')
                    ->searchable(),

                TextColumn::make('rating')
                    ->label('Rating')
                    ->sortable()
                    ->suffix('/5'),

                TextColumn::make('review')
                    ->label('Review')
                    ->limit(60)
                    ->wrap(),

                ToggleColumn::make('status')
                    ->label('Active'),

                TextColumn::make('sort_order')
                    ->label('Display Order')
                    ->sortable()
                    ->alignCenter(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Add Student Review'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order')
            ->striped();
    }
}
