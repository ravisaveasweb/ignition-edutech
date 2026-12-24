<?php

namespace App\Filament\Resources\CommonCourseUniversities\Schemas;

use App\Models\CommonCourse;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CommonCourseUniversityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // Course Selection
                Section::make('Course Information')
                    ->description('Select the course associated with this university.')
                    ->icon('heroicon-o-academic-cap')
                    ->schema([
                        Select::make('common_course_id')
                            ->label('Select Course')
                            ->options(
                                fn () => CommonCourse::query()
                                    ->orderBy('name')
                                    ->pluck('name', 'id')
                            )
                            ->searchable()
                            ->preload()
                            ->required()
                            ->columnSpanFull(),
                    ]),

                // University Details
                Section::make('University Information')
                    ->description('Enter the basic university details.')
                    ->icon('heroicon-o-building-library')
                    ->columns(2)
                    ->schema([
                        TextInput::make('university_name')
                            ->label('University Name')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('slug')
                            ->label('University Slug')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Used for the university URL.'),

                        TextInput::make('location')
                            ->label('City / Location')
                            ->maxLength(255),

                        TextInput::make('state')
                            ->label('State')
                            ->maxLength(255),

                        Select::make('university_type')
                            ->label('University Type')
                            ->options([
                                'Central University' => 'Central University',
                                'State University' => 'State University',
                                'Private University' => 'Private University',
                                'Deemed University' => 'Deemed University',
                                'Government University' => 'Government University',
                                'Other' => 'Other',
                            ])
                            ->searchable(),

                        TextInput::make('recognition')
                            ->label('Recognition / Accreditation')
                            ->placeholder('UGC, NAAC A++, AICTE')
                            ->maxLength(255),
                    ]),

                // Course Information
                Section::make('Course & Study Information')
                    ->description('Configure course availability and eligibility.')
                    ->icon('heroicon-o-book-open')
                    ->columns(2)
                    ->schema([
                        Select::make('study_mode')
                            ->label('Study Mode')
                            ->options([
                                'Online' => 'Online',
                                'Distance' => 'Distance',
                                'Regular' => 'Regular',
                                'Hybrid' => 'Hybrid',
                            ])
                            ->searchable(),

                        TextInput::make('duration')
                            ->label('Course Duration')
                            ->placeholder('2 Years')
                            ->maxLength(100),

                        Textarea::make('eligibility')
                            ->label('Eligibility Criteria')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                // Description
                Section::make('University Description')
                    ->description('Add a short description of the university.')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Textarea::make('description')
                            ->label('Description')
                            ->rows(5)
                            ->columnSpanFull(),
                    ]),

                // Media
                Section::make('University Media & Website')
                    ->description('Upload the university logo and add its website.')
                    ->icon('heroicon-o-photo')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('logo')
                            ->label('University Logo')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('common-course-universities')
                            ->visibility('public')
                            ->maxSize(2048),

                        TextInput::make('website_url')
                            ->label('Official Website URL')
                            ->url()
                            ->placeholder('https://example.com')
                            ->maxLength(255),
                    ]),

                // Publishing
                Section::make('Publishing Settings')
                    ->description('Manage visibility and display order.')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->columns(2)
                    ->schema([
                        Toggle::make('status')
                            ->label('Active Status')
                            ->default(true)
                            ->required(),

                        TextInput::make('sort_order')
                            ->label('Display Order')
                            ->numeric()
                            ->default(0)
                            ->minValue(0)
                            ->required(),
                    ]),
            ]);
    }
}
