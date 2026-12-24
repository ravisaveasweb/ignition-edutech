<?php

namespace App\Filament\Resources\CommonCourseDetails\Schemas;

use App\Models\CommonCourse;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CommonCourseDetailForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Course Selection')
                ->description('Select the course for which you want to manage detailed information.')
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
                        ->unique(
                            table: 'common_course_details',
                            column: 'common_course_id',
                            ignoreRecord: true,
                        )
                        ->columnSpanFull(),
                ]),

            Section::make('Course Overview')
                ->icon('heroicon-o-document-text')
                ->schema([
                    Textarea::make('overview')
                        ->label('Detailed Overview')
                        ->rows(6)
                        ->columnSpanFull(),

                    Textarea::make('eligibility')
                        ->label('Eligibility Criteria')
                        ->rows(5)
                        ->columnSpanFull(),

                    Textarea::make('educational_qualification')
                        ->label('Educational Qualification')
                        ->rows(4)
                        ->columnSpanFull(),
                ]),

            Section::make('Admission Information')
                ->icon('heroicon-o-clipboard-document-check')
                ->schema([
                    Textarea::make('admission_process')
                        ->label('Admission Process')
                        ->rows(6)
                        ->columnSpanFull(),
                ]),

            Section::make('Syllabus & Course Structure')
                ->icon('heroicon-o-book-open')
                ->schema([
                    Textarea::make('syllabus_overview')
                        ->label('Syllabus Overview')
                        ->rows(6)
                        ->columnSpanFull(),

                    Textarea::make('course_structure')
                        ->label('Course Structure')
                        ->rows(6)
                        ->columnSpanFull(),
                ]),

            Section::make('Career & Opportunities')
                ->icon('heroicon-o-briefcase')
                ->schema([
                    Textarea::make('career_overview')
                        ->label('Career Overview')
                        ->rows(6)
                        ->columnSpanFull(),

                    Textarea::make('scope')
                        ->label('Future Scope')
                        ->rows(6)
                        ->columnSpanFull(),
                ]),

            Section::make('Additional Information')
                ->icon('heroicon-o-information-circle')
                ->columns(2)
                ->schema([
                    TextInput::make('average_duration')
                        ->label('Average Duration')
                        ->placeholder('2 Years')
                        ->maxLength(255),

                    TextInput::make('study_mode')
                        ->label('Study Mode')
                        ->placeholder('Online / Distance / Regular')
                        ->maxLength(255),
                ]),

            Section::make('SEO Settings')
                ->icon('heroicon-o-magnifying-glass')
                ->schema([
                    TextInput::make('meta_title')
                        ->label('Meta Title')
                        ->maxLength(255)
                        ->columnSpanFull(),

                    Textarea::make('meta_description')
                        ->label('Meta Description')
                        ->rows(4)
                        ->maxLength(500)
                        ->columnSpanFull(),
                ]),

        ]);
    }
}