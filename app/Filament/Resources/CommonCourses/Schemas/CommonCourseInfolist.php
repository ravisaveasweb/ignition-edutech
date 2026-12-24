<?php

namespace App\Filament\Resources\CommonCourses\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CommonCourseInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Basic Course Information')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('name')
                            ->label('Course Name'),

                        TextEntry::make('short_name')
                            ->label('Short Name'),

                        TextEntry::make('full_form')
                            ->label('Full Form'),

                        TextEntry::make('slug'),

                        TextEntry::make('category')
                            ->label('Category'),

                        TextEntry::make('level')
                            ->label('Course Level'),

                        TextEntry::make('duration'),

                        TextEntry::make('mode')
                            ->label('Study Mode'),

                        TextEntry::make('eligibility')
                            ->columnSpanFull(),

                    ]),

                Section::make('Course Description')
                    ->schema([

                        TextEntry::make('description')
                            ->columnSpanFull(),

                        TextEntry::make('overview')
                            ->columnSpanFull(),

                    ]),

                Section::make('Course Image')
                    ->schema([

                        ImageEntry::make('image')
                            ->disk('public')
                            ->height(150),

                    ]),

                Section::make('Additional Information')
                    ->columns(2)
                    ->schema([

                        TextEntry::make('tags')
                            ->badge()
                            ->listWithLineBreaks(),

                        IconEntry::make('is_popular')
                            ->label('Popular Course')
                            ->boolean(),

                        IconEntry::make('status')
                            ->label('Active Status')
                            ->boolean(),

                        TextEntry::make('sort_order')
                            ->numeric(),

                        TextEntry::make('created_at')
                            ->dateTime(),

                        TextEntry::make('updated_at')
                            ->dateTime(),

                    ]),

            ]);
    }
}