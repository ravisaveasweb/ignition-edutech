<?php

namespace App\Filament\Resources\CommonUniversities\Tables;

use App\Models\CommonUniversity;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CommonUniversitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'asc')
            ->extraAttributes([
                'class' => 'ign-common-universities-grid-scope',
            ])

            ->columns([
                ImageColumn::make('logo')
                    ->label('Logo')
                    ->getStateUsing(function (CommonUniversity $record) {
                        $logo = $record->logo;

                        if (! $logo) {
                            return null;
                        }

                        if (
                            str_starts_with($logo, 'http://') ||
                            str_starts_with($logo, 'https://')
                        ) {
                            return $logo;
                        }

                        if (str_starts_with($logo, 'img/')) {
                            return asset($logo);
                        }

                        return asset(
                            'storage/' . ltrim(
                                str_replace('storage/', '', $logo),
                                '/'
                            )
                        );
                    })

                    ->url(fn(CommonUniversity $record) => url('/universities/' . $record->slug))
                    ->openUrlInNewTab()

                    ->height(55)
                    ->width(75)
                    ->square(true)
                    ->extraImgAttributes([
                        'style' => 'object-fit: contain;',
                    ])
                    ->placeholder('No Logo'),


                TextColumn::make('name')
                    ->label('University Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn($record) => $record->slug)
                    ->url(fn (CommonUniversity $record) => url('/universities/' . $record->slug))
                  ->openUrlInNewTab(),
                    

                TextColumn::make('education_type')
                    ->label('Education Type')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Not specified'),

                TextColumn::make('location')
                    ->label('Location')
                    ->searchable()
                    ->sortable()
                    ->placeholder('Not specified'),

                TextColumn::make('mode')
                    ->label('Learning Mode')
                    ->badge()
                    ->placeholder('Not specified'),

                TextColumn::make('established_year')
                    ->label('Established')
                    ->sortable()
                    ->placeholder('—'),

                TextColumn::make('program_count')
                    ->label('Programs')
                    ->sortable()
                    ->placeholder('—'),

                ToggleColumn::make('status')
                    ->label('Status'),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable()
                    ->alignCenter(),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('status')
                    ->label('University Status')
                    ->placeholder('All Universities')
                    ->trueLabel('Active')
                    ->falseLabel('Inactive'),

                SelectFilter::make('education_type')
                    ->label('Education Type')
                    ->options(fn() => CommonUniversity::query()
                        ->whereNotNull('education_type')
                        ->distinct()
                        ->pluck('education_type', 'education_type')
                        ->toArray()),

                SelectFilter::make('mode')
                    ->label('Learning Mode')
                    ->options(fn() => CommonUniversity::query()
                        ->whereNotNull('mode')
                        ->distinct()
                        ->pluck('mode', 'mode')
                        ->toArray()),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Edit'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->striped()
            ->paginated([10, 25, 50, 100])
            ->defaultPaginationPageOption(25);
    }
}
