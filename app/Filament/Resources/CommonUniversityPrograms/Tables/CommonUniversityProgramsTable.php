<?php

namespace App\Filament\Resources\CommonUniversityPrograms\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use App\Models\CommonUniversityProgram;

class CommonUniversityProgramsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->extraAttributes([
                'class' => 'ign-university-programs-grid-scope',
            ])
            ->columns([
                ImageColumn::make('image')
                    ->label('Program Image')
                    ->getStateUsing(function (CommonUniversityProgram $record) {
                        $image = $record->image;

                        if (! $image) {
                            return null;
                        }

                        if (
                            str_starts_with($image, 'http://') ||
                            str_starts_with($image, 'https://')
                        ) {
                            return $image;
                        }

                        if (str_starts_with($image, 'img/')) {
                            return asset($image);
                        }

                        return asset(
                            'storage/' . ltrim(
                                str_replace('storage/', '', $image),
                                '/'
                            )
                        );
                    })

                    ->url(fn(CommonUniversityProgram $record) => $record->university
                        ? route('common-universities.show', $record->university->slug)
                        : null)
                    ->openUrlInNewTab()

                    ->height(50)
                    ->width(65)
                    ->square(true)
                    ->extraImgAttributes([
                        'style' => 'object-fit: contain;',
                    ])
                    ->placeholder('No Image'),


                TextColumn::make('name')
                    ->label('Program')
                    ->searchable()
                    ->sortable()
                    ->description(fn($record) => $record->slug)
                    ->weight('bold')
                    ->url(fn(CommonUniversityProgram $record) => $record->university
                        ? route('common-universities.show', $record->university->slug)
                        : null)
                    ->openUrlInNewTab(),

                TextColumn::make('university.name')
                    ->label('University')
                    ->searchable()
                    ->sortable()
                    ->url(fn(CommonUniversityProgram $record) => $record->university
                        ? url('/universities/' . $record->university->slug)
                        : null)
                    ->openUrlInNewTab(),

                TextColumn::make('category')
                    ->badge()
                    ->searchable(),

                TextColumn::make('level')
                    ->badge()
                    ->toggleable(),

                TextColumn::make('mode')
                    ->badge()
                    ->toggleable(),

                TextColumn::make('duration')
                    ->sortable(),

                TextColumn::make('fee')
                    ->money('INR', locale: 'en_IN')
                    ->sortable(),

                TextColumn::make('url')
                    ->label('Program URL')
                    ->url(fn($record) => $record->url)
                    ->openUrlInNewTab()
                    ->limit(25)
                    ->toggleable(isToggledHiddenByDefault: true),

                ToggleColumn::make('status')
                    ->label('Active'),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('status')
                    ->label('Status'),

                SelectFilter::make('common_university_id')
                    ->label('University')
                    ->relationship('university', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('category')
                    ->options(fn() => \App\Models\CommonUniversityProgram::query()
                        ->whereNotNull('category')
                        ->distinct()
                        ->pluck('category', 'category')
                        ->all()),

                SelectFilter::make('mode')
                    ->options(fn() => \App\Models\CommonUniversityProgram::query()
                        ->whereNotNull('mode')
                        ->distinct()
                        ->pluck('mode', 'mode')
                        ->all()),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('sort_order')
            ->striped()
            ->paginationPageOptions([10, 25, 50, 100])
            ->defaultPaginationPageOption(25);
    }
}
