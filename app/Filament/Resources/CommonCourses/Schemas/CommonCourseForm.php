<?php

namespace App\Filament\Resources\CommonCourses\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;


class CommonCourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Basic Course Information')
                    ->description('Enter the main information about the course.')
                    ->icon('heroicon-o-academic-cap')
                    ->columns(2)
                    ->schema([

                        TextInput::make('name')
                            ->label('Course Name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('slug', Str::slug($state));
                            }),

                        TextInput::make('short_name')
                            ->label('Short Name')
                            ->maxLength(100),

                        TextInput::make('full_form')
                            ->label('Full Form')
                            ->maxLength(255),

                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        TextInput::make('sort_order')
                            ->numeric()
                            ->default(0)
                            ->required(),

                    ]),

                Section::make('Course Classification')
                    ->columns(2)
                    ->schema([

                        TextInput::make('category')
                            ->label('Course Category')
                            ->placeholder('Management, Computer Science, Commerce'),

                        TextInput::make('level')
                            ->label('Course Level')
                            ->placeholder('Undergraduate / Postgraduate'),

                        TextInput::make('duration')
                            ->label('Course Duration')
                            ->placeholder('2 Years'),

                        TextInput::make('mode')
                            ->label('Study Mode')
                            ->placeholder('Online / Distance / Regular'),

                        Textarea::make('eligibility')
                            ->label('Eligibility')
                            ->rows(3)
                            ->columnSpanFull(),

                    ]),

                Section::make('Course Description')
                    ->schema([

                        Textarea::make('description')
                            ->label('Short Description')
                            ->rows(4)
                            ->columnSpanFull(),

                        Textarea::make('overview')
                            ->label('Course Overview')
                            ->rows(7)
                            ->columnSpanFull(),

                    ]),

                Section::make('Course Image')
                    ->description('Upload a new course image or retain the existing image.')
                    ->schema([

                        FileUpload::make('image')
                            ->label('Course Image')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('common-courses')
                            ->visibility('public')
                            ->maxSize(2048)
                            ->imagePreviewHeight('150')
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),

                    ]),

                Section::make('Additional Information')
                    ->columns(2)
                    ->schema([

                        TagsInput::make('tags')
                            ->label('Course Tags')
                            ->placeholder('Add course tags')
                            ->columnSpanFull(),

                        Toggle::make('is_popular')
                            ->label('Popular Course')
                            ->default(false),

                        Toggle::make('status')
                            ->label('Active Status')
                            ->default(true),

                    ]),

            ]);
    }
}
