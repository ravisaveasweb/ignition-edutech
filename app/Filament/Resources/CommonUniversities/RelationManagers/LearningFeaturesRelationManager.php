<?php

namespace App\Filament\Resources\CommonUniversities\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Filament\Forms\Components\FileUpload;

class LearningFeaturesRelationManager extends RelationManager
{
    protected static string $relationship = 'learningFeaturesForAdmin';

    protected static ?string $title = 'Learning Features';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Learning Feature Details')
                ->schema([
                    TextInput::make('number')
                        ->label('Feature Number')
                        ->maxLength(255),

                    TextInput::make('title')
                        ->label('Feature Title')
                        ->required()
                        ->maxLength(255),

                    // TextInput::make('icon')
                    //     ->label('Icon Class')
                    //     ->placeholder('Example: bi bi-mortarboard')
                    //     ->maxLength(255),

                    FileUpload::make('icon')
                        ->label('Upload Feature Icon')
                        ->image()
                        ->disk('public')
                        ->directory('common-universities/learning-feature-icons')
                        ->visibility('public')
                        ->imageEditor()
                        ->imagePreviewHeight('100')
                        ->maxSize(2048)
                        ->openable()
                        ->downloadable()
                        ->helperText('Upload a PNG, JPG, SVG or WebP icon.'),

                    Textarea::make('description')
                        ->label('Description')
                        ->rows(4)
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
            ->recordTitleAttribute('title')
            ->columns([
                TextColumn::make('number')
                    ->label('Number')
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Feature')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('icon')
                    ->label('Icon')
                    ->toggleable(),

                TextColumn::make('description')
                    ->label('Description')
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
                    ->label('Add Learning Feature'),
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
