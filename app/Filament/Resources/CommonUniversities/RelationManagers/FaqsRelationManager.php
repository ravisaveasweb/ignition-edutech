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

class FaqsRelationManager extends RelationManager
{
    protected static string $relationship = 'faqsForAdmin';

    protected static ?string $title = 'Frequently Asked Questions';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('FAQ Details')
                ->schema([
                    TextInput::make('question')
                        ->label('Question')
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),

                    Textarea::make('answer')
                        ->label('Answer')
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
            ->recordTitleAttribute('question')
            ->columns([
                TextColumn::make('question')
                    ->label('Question')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),

                TextColumn::make('answer')
                    ->label('Answer')
                    ->limit(80)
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
                    ->label('Add FAQ'),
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
