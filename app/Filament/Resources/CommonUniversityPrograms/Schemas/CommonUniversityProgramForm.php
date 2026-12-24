<?php

namespace App\Filament\Resources\CommonUniversityPrograms\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CommonUniversityProgramForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('University & Program Information')
                    ->columns(2)
                    ->schema([
                        Select::make('common_university_id')
                            ->label('University')
                            ->relationship('university', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('name')
                            ->label('Program Name')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('slug', Str::slug($state));
                            }),

                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true),

                        TextInput::make('category')
                            ->placeholder('e.g. Management'),

                        TextInput::make('level')
                            ->placeholder('e.g. Postgraduate'),

                        TextInput::make('mode')
                            ->placeholder('e.g. Online'),

                        TextInput::make('duration')
                            ->placeholder('e.g. 2 Years'),

                        TextInput::make('fee')
                            ->numeric()
                            ->prefix('₹')
                            ->placeholder('Enter program fee'),
                    ]),

                Section::make('Program Details')
                    ->schema([
                        Textarea::make('eligibility')
                            ->rows(3)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->rows(5)
                            ->columnSpanFull(),

                        TextInput::make('url')
                            ->label('Program URL')
                            ->url()
                            ->columnSpanFull(),
                    ]),

                Section::make('Program Image')
                    ->schema([
                        FileUpload::make('image')
                            ->image()
                            ->disk('public')
                            ->directory('common-universities/programs')
                            ->imageEditor()
                            ->maxSize(5120)
                            ->columnSpanFull(),
                    ]),

                Section::make('Publishing Settings')
                    ->columns(2)
                    ->schema([
                        Toggle::make('status')
                            ->label('Active')
                            ->default(true)
                            ->required(),

                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->required(),
                    ]),
            ]);
    }
}
