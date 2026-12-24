<?php

namespace App\Filament\Resources\CommonCourseUniversities\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CommonCourseUniversityInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Course Information')
                    ->icon('heroicon-o-academic-cap')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('course.name')
                            ->label('Associated Course')
                            ->placeholder('-'),

                        TextEntry::make('course.short_name')
                            ->label('Course Short Name')
                            ->placeholder('-'),
                    ]),

                Section::make('University Information')
                    ->icon('heroicon-o-building-library')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('university_name')
                            ->label('University Name')
                            ->weight('bold'),

                        TextEntry::make('slug')
                            ->label('Slug'),

                        TextEntry::make('location')
                            ->label('Location'),

                        TextEntry::make('state')
                            ->label('State'),

                        TextEntry::make('university_type')
                            ->label('University Type')
                            ->badge(),

                        TextEntry::make('recognition')
                            ->label('Recognition / Accreditation'),
                    ]),

                Section::make('Course & Study Information')
                    ->icon('heroicon-o-book-open')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('study_mode')
                            ->label('Study Mode')
                            ->badge(),

                        TextEntry::make('duration')
                            ->label('Duration'),

                        TextEntry::make('eligibility')
                            ->label('Eligibility Criteria')
                            ->columnSpanFull(),
                    ]),

                Section::make('University Description')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        TextEntry::make('description')
                            ->label('Description')
                            ->columnSpanFull(),
                    ]),

                Section::make('Media & Website')
                    ->icon('heroicon-o-photo')
                    ->columns(2)
                    ->schema([
                        ImageEntry::make('logo')
                            ->label('University Logo')
                            ->disk('public')
                            ->height(100),

                        TextEntry::make('website_url')
                            ->label('Official Website')
                            ->url(fn ($state) => $state)
                            ->openUrlInNewTab()
                            ->placeholder('-'),
                    ]),

                Section::make('Publishing Information')
                    ->icon('heroicon-o-cog-6-tooth')
                    ->columns(2)
                    ->schema([
                        IconEntry::make('status')
                            ->label('Active Status')
                            ->boolean(),

                        TextEntry::make('sort_order')
                            ->label('Display Order'),

                        TextEntry::make('created_at')
                            ->label('Created At')
                            ->dateTime('d M Y, h:i A'),

                        TextEntry::make('updated_at')
                            ->label('Last Updated')
                            ->dateTime('d M Y, h:i A'),
                    ]),
            ]);
    }
}
