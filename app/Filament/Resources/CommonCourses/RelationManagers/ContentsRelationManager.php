<?php

namespace App\Filament\Resources\CommonCourses\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContentsRelationManager extends RelationManager
{
    protected static string $relationship = 'contents';

    protected static ?string $title = 'Course Contents';

    protected static ?string $recordTitleAttribute = 'title';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Content Information')
                    ->description('Add a content section to this course.')
                    ->columns(2)
                    ->schema([

                        TextInput::make('content_type')
                            ->label('Content Type')
                            ->placeholder('Specializations, Syllabus, FAQ, Careers')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('title')
                            ->label('Section Title')
                            ->placeholder('Enter section title')
                            ->maxLength(255),

                        TextInput::make('subtitle')
                            ->label('Section Subtitle')
                            ->maxLength(255),

                        TextInput::make('sort_order')
                            ->label('Display Order')
                            ->numeric()
                            ->default(0)
                            ->required(),

                        Textarea::make('description')
                            ->label('Section Description')
                            ->rows(5)
                            ->columnSpanFull(),

                    ]),

                Section::make('Dynamic Content Data')
                    ->description('Add structured information using key-value pairs.')
                    ->schema([

                        KeyValue::make('content_data')
                            ->label('Content Data')
                            ->keyLabel('Field Name')
                            ->valueLabel('Field Value')
                            ->addActionLabel('Add Content Field')
                            ->reorderable()
                            ->columnSpanFull(),

                    ]),

                Section::make('Media Information')
                    ->columns(2)
                    ->schema([

                        FileUpload::make('image')
                            ->label('Section Image')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('common-course-contents')
                            ->visibility('public'),

                        TextInput::make('icon')
                            ->label('Icon Class')
                            ->placeholder('bi bi-book'),

                    ]),

                Section::make('Publishing Settings')
                    ->schema([

                        Toggle::make('status')
                            ->label('Active Status')
                            ->default(true)
                            ->required(),

                    ]),

            ]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Content Information')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('content_type')
                            ->label('Content Type'),

                        TextEntry::make('title')
                            ->label('Section Title'),

                        TextEntry::make('subtitle')
                            ->label('Subtitle'),

                        TextEntry::make('sort_order')
                            ->label('Display Order')
                            ->numeric(),

                        TextEntry::make('description')
                            ->columnSpanFull(),

                    ]),

                Section::make('Dynamic Content Data')
                    ->schema([

                        TextEntry::make('content_data')
                            ->formatStateUsing(
                                fn ($state) => is_array($state)
                                    ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                                    : ($state ?? '-')
                            )
                            ->columnSpanFull(),

                    ]),

                Section::make('Media Information')
                    ->columns(2)
                    ->schema([

                        ImageEntry::make('image')
                            ->disk('public')
                            ->height(120),

                        TextEntry::make('icon')
                            ->label('Icon Class'),

                    ]),

                Section::make('Publishing Information')
                    ->columns(2)
                    ->schema([

                        IconEntry::make('status')
                            ->label('Active Status')
                            ->boolean(),

                        TextEntry::make('created_at')
                            ->dateTime(),

                        TextEntry::make('updated_at')
                            ->dateTime(),

                    ]),

            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'asc')

            ->columns([

                TextColumn::make('content_type')
                    ->label('Content Type')
                    ->badge()
                    ->searchable()
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Section Title')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('subtitle')
                    ->label('Subtitle')
                    ->searchable()
                    ->toggleable(),

                ImageColumn::make('image')
                    ->label('Image')
                    ->disk('public')
                    ->square(),

                TextColumn::make('icon')
                    ->label('Icon')
                    ->toggleable(),

                IconColumn::make('status')
                    ->label('Status')
                    ->boolean(),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])

            ->filters([

                SelectFilter::make('status')
                    ->options([
                        1 => 'Active',
                        0 => 'Inactive',
                    ]),

                SelectFilter::make('content_type')
                    ->label('Content Type')
                    ->options(fn () => $this->getOwnerRecord()
                        ->contents()
                        ->whereNotNull('content_type')
                        ->distinct()
                        ->orderBy('content_type')
                        ->pluck('content_type', 'content_type')
                        ->all()),

            ])

            ->headerActions([
                CreateAction::make()
                    ->label('Add Course Content')
                    ->icon('heroicon-o-plus'),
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