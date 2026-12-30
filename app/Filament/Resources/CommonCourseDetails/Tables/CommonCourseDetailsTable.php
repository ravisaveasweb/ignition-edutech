<?php

namespace App\Filament\Resources\CommonCourseDetails\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CommonCourseDetailsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->extraAttributes([
                'class' => 'ign-course-details-table-scope',
            ])

            ->columns([

                TextColumn::make('course.name')
                    ->label('Course Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('average_duration')
                    ->label('Duration')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('study_mode')
                    ->label('Study Mode')
                    ->badge()
                    ->searchable(),

                TextColumn::make('meta_title')
                    ->label('SEO Title')
                    ->limit(35)
                    ->placeholder('-')
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(),

            ])

            ->filters([

                SelectFilter::make('common_course_id')
                    ->label('Course')
                    ->relationship('course', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('study_mode')
                    ->label('Study Mode')
                    ->options([
                        'Online' => 'Online',
                        'Distance' => 'Distance',
                        'Regular' => 'Regular',
                        'Hybrid' => 'Hybrid',
                    ]),

            ])

            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
