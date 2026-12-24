<?php

namespace App\Filament\Resources\CommonUniversities\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class RecognitionsRelationManager extends RelationManager
{
    protected static string $relationship = 'recognitionsForAdmin';

    protected static ?string $title = 'University Recognitions';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Recognition Details')
                    ->schema([
                        TextInput::make('title')
                            ->label('Recognition Title')
                            ->required()
                            ->maxLength(255),

                        FileUpload::make('logo')
                            ->label('Recognition Logo')
                            ->image()
                            ->disk('public')
                            ->directory('common-universities/recognitions')
                            ->imageEditor()
                            ->visibility('public')
                            ->maxSize(2048),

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
                // ImageColumn::make('logo')
                //     ->label('Logo')
                //     ->disk('public')
                //     ->circular(),

                ImageColumn::make('logo')
                    ->label('Logo')
                    ->getStateUsing(
                        fn($record) => filled($record->logo)
                            ? (
                                str_starts_with($record->logo, 'http://') ||
                                str_starts_with($record->logo, 'https://')
                                ? $record->logo
                                : (
                                    str_starts_with($record->logo, 'img/') ||
                                    str_starts_with($record->logo, 'storage/')
                                    ? asset($record->logo)
                                    : asset('storage/' . ltrim($record->logo, '/'))
                                )
                            )
                            : null
                    )
                    ->height(50)
                    ->width(70)
                    ->extraImgAttributes([
                        'style' => 'object-fit: contain;',
                    ]),



                TextColumn::make('title')
                    ->label('Recognition')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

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
                    ->label('Add Recognition'),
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
