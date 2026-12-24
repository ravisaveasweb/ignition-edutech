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

class BenefitsRelationManager extends RelationManager
{
    protected static string $relationship = 'benefitsForAdmin';

    protected static ?string $title = 'University Benefits';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Benefit Details')
                ->schema([
                    TextInput::make('title')
                        ->label('Benefit Title')
                        ->required()
                        ->maxLength(255),



                    // TextInput::make('icon')
                    //     ->label('Icon Class')
                    //     ->placeholder('Example: bi bi-award')
                    //     ->maxLength(255),

                    FileUpload::make('icon')
                        ->label('Upload Benefit Icon')
                        ->image()
                        ->disk('public')
                        ->directory('common-universities/benefit-icons')
                        ->visibility('public')
                        ->imageEditor()
                        ->imagePreviewHeight('100')
                        ->maxSize(2048)
                        ->helperText('Upload PNG, JPG, SVG or WebP benefit icons.'),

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
                TextColumn::make('title')
                    ->label('Benefit')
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
                    ->label('Add Benefit'),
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
