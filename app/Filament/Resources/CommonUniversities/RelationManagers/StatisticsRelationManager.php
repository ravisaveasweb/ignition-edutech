<?php

namespace App\Filament\Resources\CommonUniversities\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Filament\Forms\Components\FileUpload;

class StatisticsRelationManager extends RelationManager
{
    protected static string $relationship = 'statisticsForAdmin';

    protected static ?string $title = 'University Statistics';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Statistic Details')
                ->schema([
                    TextInput::make('value')
                        ->label('Statistic Value')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('label')
                        ->label('Statistic Label')
                        ->required()
                        ->maxLength(255),

                    // TextInput::make('icon')
                    //     ->label('Icon Class')
                    //     ->placeholder('Example: bi bi-people')
                    //     ->maxLength(255),

                    FileUpload::make('icon')
    ->label('Upload Statistic Icon')
    ->image()
    ->disk('public')
    ->directory('common-universities/statistic-icons')
    ->visibility('public')
    ->imagePreviewHeight('100')
    ->maxSize(2048)
    ->openable()
    ->downloadable()
    ->helperText('Upload a PNG, JPG or WebP icon.'),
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
            ->recordTitleAttribute('label')
            ->columns([
                TextColumn::make('value')
                    ->label('Value')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('label')
                    ->label('Statistic')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('icon')
                    ->label('Icon')
                    ->toggleable(),

                ToggleColumn::make('status')
                    ->label('Active'),

                TextColumn::make('sort_order')
                    ->label('Display Order')
                    ->sortable()
                    ->alignCenter(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Add Statistic'),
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
