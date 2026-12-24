<?php

namespace App\Filament\Resources\CommonCourseDetails\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CommonCourseDetailInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Course Information')
                ->columns(2)
                ->schema([
                    TextEntry::make('course.name')
                        ->label('Course Name')
                        ->placeholder('-'),

                    TextEntry::make('course.short_name')
                        ->label('Short Name')
                        ->placeholder('-'),

                    TextEntry::make('average_duration')
                        ->label('Average Duration')
                        ->placeholder('-'),

                    TextEntry::make('study_mode')
                        ->label('Study Mode')
                        ->placeholder('-'),
                ]),

            Section::make('Course Overview')
                ->schema([
                    TextEntry::make('overview')
                        ->label('Detailed Overview')
                        ->placeholder('-')
                        ->columnSpanFull(),

                    TextEntry::make('eligibility')
                        ->label('Eligibility')
                        ->placeholder('-')
                        ->columnSpanFull(),

                    TextEntry::make('educational_qualification')
                        ->label('Educational Qualification')
                        ->placeholder('-')
                        ->columnSpanFull(),
                ]),

            Section::make('Admission Information')
                ->schema([
                    TextEntry::make('admission_process')
                        ->placeholder('-')
                        ->columnSpanFull(),
                ]),

            Section::make('Syllabus & Course Structure')
                ->schema([
                    TextEntry::make('syllabus_overview')
                        ->placeholder('-')
                        ->columnSpanFull(),

                    TextEntry::make('course_structure')
                        ->placeholder('-')
                        ->columnSpanFull(),
                ]),

            Section::make('Career & Opportunities')
                ->schema([
                    TextEntry::make('career_overview')
                        ->placeholder('-')
                        ->columnSpanFull(),

                    TextEntry::make('scope')
                        ->label('Future Scope')
                        ->placeholder('-')
                        ->columnSpanFull(),
                ]),

            Section::make('SEO Information')
                ->schema([
                    TextEntry::make('meta_title')
                        ->placeholder('-'),

                    TextEntry::make('meta_description')
                        ->placeholder('-')
                        ->columnSpanFull(),
                ]),

            Section::make('Record Information')
                ->columns(2)
                ->schema([
                    TextEntry::make('created_at')
                        ->dateTime()
                        ->placeholder('-'),

                    TextEntry::make('updated_at')
                        ->dateTime()
                        ->placeholder('-'),
                ]),

        ]);
    }
}