<?php

namespace App\Filament\Resources\CommonCourseUniversities\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class CommonCourseUniversitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'asc')
            ->extraAttributes([
                'class' => 'ign-course-universities-table-scope',
            ])


            ->columns([

                // ImageColumn::make('logo')
                //     ->label('Logo')
                //     ->disk('public')
                //     ->circular()
                //     ->size(45),

                ImageColumn::make('logo')
                    ->label('Logo')
                    ->getStateUsing(function ($record) {
                        if (empty($record->logo)) {
                            return null;
                        }

                        // Existing images inside public/
                        if (str_starts_with($record->logo, 'img/')) {
                            return asset($record->logo);
                        }

                        // Uploaded images inside storage/app/public/
                        return asset('storage/' . ltrim(
                            str_replace('storage/', '', $record->logo),
                            '/'
                        ));
                    })
                    ->circular()
                    ->size(45)
                    ->url(fn($record) => route('common-universities.show', [
                        'slug' => $record->slug,
                    ]))
                    ->openUrlInNewTab(),


                TextColumn::make('university_name')
                    ->label('University Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn($record) => $record->location
                        ? $record->location . ', ' . $record->state
                        : $record->state)
                    ->url(fn($record) => route('common-universities.show', [
                        'slug' => $record->slug,
                    ]))
                    ->openUrlInNewTab(),

                TextColumn::make('course.name')
                    ->label('Course')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('university_type')
                    ->label('University Type')
                    ->badge()
                    ->searchable()
                    ->sortable(),

                TextColumn::make('recognition')
                    ->label('Recognition')
                    ->searchable()
                    ->limit(30)
                    ->toggleable(),

                TextColumn::make('study_mode')
                    ->label('Study Mode')
                    ->badge()
                    ->color('success')
                    ->sortable(),

                TextColumn::make('duration')
                    ->label('Duration')
                    ->sortable(),

                IconColumn::make('status')
                    ->label('Status')
                    ->boolean(),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Created Date')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([

                SelectFilter::make('common_course_id')
                    ->label('Course')
                    ->relationship('course', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('university_type')
                    ->label('University Type')
                    ->options([
                        'Central University' => 'Central University',
                        'State University' => 'State University',
                        'Private University' => 'Private University',
                        'Deemed University' => 'Deemed University',
                        'Government University' => 'Government University',
                        'Other' => 'Other',
                    ]),

                SelectFilter::make('study_mode')
                    ->label('Study Mode')
                    ->options([
                        'Online' => 'Online',
                        'Distance' => 'Distance',
                        'Regular' => 'Regular',
                        'Hybrid' => 'Hybrid',
                    ]),

                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        1 => 'Active',
                        0 => 'Inactive',
                    ]),
            ])

            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
