<?php

namespace App\Filament\Resources\CommonCourseContents\Schemas;

use App\Models\CommonCourse;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CommonCourseContentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Course Information')
                ->icon('heroicon-o-academic-cap')
                ->schema([
                    Select::make('common_course_id')
                        ->label('Select Course')
                        ->options(fn () => CommonCourse::query()
                            ->orderBy('name')
                            ->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->required()
                        ->columnSpanFull(),
                ]),

            Section::make('Content Information')
                ->icon('heroicon-o-document-text')
                ->columns(2)
                ->schema([
                    Select::make('content_type')
                        ->label('Content Type')
                        ->options([
                            'overview' => 'Course Overview',
                            'specializations' => 'Specializations',
                            'syllabus' => 'Syllabus & Subjects',
                            'eligibility' => 'Eligibility',
                            'admission' => 'Admission Process',
                            'career' => 'Career Opportunities',
                            'scope' => 'Career Scope',
                            'faq' => 'Frequently Asked Questions',
                            'other' => 'Other',
                        ])
                        ->searchable()
                        ->required(),

                    TextInput::make('title')
                        ->label('Content Title')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('subtitle')
                        ->label('Content Subtitle')
                        ->maxLength(255),

                    Textarea::make('description')
                        ->label('Content Description')
                        ->rows(5)
                        ->columnSpanFull(),
                ]),

            Section::make('Dynamic Content Data')
                ->description('Add structured fields such as subjects, questions, answers, and other details.')
                ->icon('heroicon-o-code-bracket')
                ->schema([
                    KeyValue::make('content_data')
                        ->label('Content Fields')
                        ->keyLabel('Field Name')
                        ->valueLabel('Field Value')
                        ->addActionLabel('Add Content Field')
                        ->reorderable()
                        ->columnSpanFull(),
                ]),

            Section::make('Media Information')
                ->icon('heroicon-o-photo')
                ->columns(2)
                ->schema([
                    // FileUpload::make('image')
                    //     ->label('Content Image')
                    //     ->image()
                    //     ->imageEditor()
                    //     ->disk('public')
                    //     ->directory('common-course-contents')
                    //     ->visibility('public')
                    //     ->maxSize(2048),

                    TextInput::make('icon')
                        ->label('Icon Class')
                        ->placeholder('heroicon-o-academic-cap')
                        ->maxLength(255),
                ]),

            Section::make('Publishing Settings')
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
