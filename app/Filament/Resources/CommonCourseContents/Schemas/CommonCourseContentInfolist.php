<?php

namespace App\Filament\Resources\CommonCourseContents\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CommonCourseContentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Course Information')
                ->icon('heroicon-o-academic-cap')
                ->columns(2)
                ->schema([
                    TextEntry::make('course.name')
                        ->label('Course Name')
                        ->placeholder('-'),

                    TextEntry::make('course.short_name')
                        ->label('Course Short Name')
                        ->placeholder('-'),
                ]),

            Section::make('Content Information')
                ->icon('heroicon-o-document-text')
                ->columns(2)
                ->schema([
                    TextEntry::make('content_type')
                        ->label('Content Type')
                        ->badge(),

                    TextEntry::make('title')
                        ->label('Content Title')
                        ->weight('bold'),

                    TextEntry::make('subtitle')
                        ->label('Subtitle')
                        ->placeholder('-'),

                    TextEntry::make('sort_order')
                        ->label('Display Order'),

                    TextEntry::make('description')
                        ->label('Description')
                        ->columnSpanFull()
                        ->placeholder('-'),
                ]),

            Section::make('Dynamic Content Data')
                ->icon('heroicon-o-code-bracket')
                ->schema([
                    TextEntry::make('content_data')
                        ->label('Content Data')
                        ->formatStateUsing(fn ($state) => is_array($state)
                            ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                            : ($state ?? '-'))
                        ->columnSpanFull(),
                ]),

            Section::make('Media Information')
                ->icon('heroicon-o-photo')
                ->columns(2)
                ->schema([
                    ImageEntry::make('image')
                        ->label('Content Image')
                        ->disk('public')
                        ->height(120),

                    TextEntry::make('icon')
                        ->label('Icon Class')
                        ->placeholder('-'),
                ]),

            Section::make('Publishing Information')
                ->icon('heroicon-o-cog-6-tooth')
                ->columns(2)
                ->schema([
                    IconEntry::make('status')
                        ->label('Active Status')
                        ->boolean(),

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
