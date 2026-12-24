<?php

namespace App\Filament\Resources\CommonUniversities\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class CommonUniversityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Basic University Information')
                ->description('Enter the main details of the university.')
                ->icon('heroicon-o-academic-cap')
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('name')
                            ->label('University Name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function ($state, callable $set) {
                                $set('slug', \Illuminate\Support\Str::slug($state));
                            }),

                        TextInput::make('slug')
                            ->label('University Slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),

                        TextInput::make('education_type')
                            ->label('Education Type')
                            ->placeholder('Online and Distance Education'),

                        TextInput::make('established_year')
                            ->label('Established Year')
                            ->numeric()
                            ->minValue(1800)
                            ->maxValue(date('Y')),

                        TextInput::make('location')
                            ->label('University Location')
                            ->placeholder('Mumbai, Maharashtra'),

                        TextInput::make('mode')
                            ->label('Learning Mode')
                            ->placeholder('Online / Distance / Regular'),

                        TextInput::make('program_count')
                            ->label('Total Programs')
                            ->placeholder('100+'),
                    ]),

                    Textarea::make('short_description')
                        ->label('Short Description')
                        ->rows(3)
                        ->columnSpanFull(),
                ])
                ->columnSpanFull(),

            Section::make('University Images')
                ->description('Upload the university logo and page images.')
                ->icon('heroicon-o-photo')
                ->schema([
                    Grid::make(3)->schema([
                        FileUpload::make('logo')
                            ->label('University Logo')
                            ->image()
                            ->disk('public')
                            ->directory('common-universities/logos')
                            ->imageEditor()
                            ->maxSize(2048),

                        FileUpload::make('hero_image')
                            ->label('Hero Background Image')
                            ->image()
                            ->disk('public')
                            ->directory('common-universities/hero')
                            ->imageEditor()
                            ->maxSize(5120),

                        FileUpload::make('about_image')
                            ->label('About Section Image')
                            ->image()
                            ->disk('public')
                            ->directory('common-universities/about')
                            ->imageEditor()
                            ->maxSize(5120),
                    ]),
                ])
                ->columnSpanFull(),

            Section::make('About University')
                ->description('Manage the university introduction and overview.')
                ->icon('heroicon-o-information-circle')
                ->schema([
                    TextInput::make('about_title')
                        ->label('About Section Title')
                        ->maxLength(255),

                    Textarea::make('about_intro')
                        ->label('About Introduction')
                        ->rows(3),

                    RichEditor::make('about_content')
                        ->label('About University Content')
                        ->columnSpanFull(),
                ])
                ->columnSpanFull(),

            Section::make('About This University')
                ->description('Configure the heading and introduction.')
                ->icon('heroicon-o-star')
                ->schema([
                    TextInput::make('why_title')
                        ->label('Section Title')
                        ->maxLength(255),

                    Textarea::make('why_intro')
                        ->label('Section Introduction')
                        ->rows(3),
                ])
                ->columnSpanFull(),

            Section::make('University Guide')
                ->description('Add detailed university guidance content.')
                ->icon('heroicon-o-book-open')
                ->schema([
                    RichEditor::make('guide_content')
                        ->label('Guide Content')
                        ->columnSpanFull(),
                ])
                ->columnSpanFull(),

            Section::make('SEO Information')
                ->description('Configure search engine metadata.')
                ->icon('heroicon-o-magnifying-glass')
                ->schema([
                    TextInput::make('seo_title')
                        ->label('SEO Title')
                        ->maxLength(255),

                    Textarea::make('seo_description')
                        ->label('SEO Description')
                        ->rows(3)
                        ->maxLength(500),
                ])
                ->columnSpanFull(),

            Section::make('Publishing Settings')
                ->description('Manage university visibility and display order.')
                ->icon('heroicon-o-cog-6-tooth')
                ->schema([
                    Grid::make(2)->schema([
                        Toggle::make('status')
                            ->label('Active University')
                            ->default(true)
                            ->inline(false),

                        TextInput::make('sort_order')
                            ->label('Display Order')
                            ->numeric()
                            ->default(0)
                            ->required(),
                    ]),
                ])
                ->columnSpanFull(),
        ]);
    }
}
