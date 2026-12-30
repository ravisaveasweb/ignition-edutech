<?php

namespace App\Filament\Resources\CommonUniversityContents\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use App\Models\CommonUniversity;


class CommonUniversityContentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->extraAttributes([
                'class' => 'ign-university-content-grid-scope',
            ])
            ->columns([
                ImageColumn::make('logo')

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
                    ->height(50)
                    ->width(65)
                    ->square(true)
                    ->extraImgAttributes([
                        'style' => 'object-fit: contain;',
                    ])
                    ->placeholder('No Logo'),

                TextColumn::make('name')
                    ->label('University')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn($record) => $record->location),

                TextColumn::make('education_type')
                    ->badge()
                    ->searchable(),

                TextColumn::make('mode')
                    ->badge(),

                TextColumn::make('established_year')
                    ->label('Established')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TernaryFilter::make('status')
                    ->label('University Status'),

                SelectFilter::make('education_type')
                    ->options(fn() => \App\Models\CommonUniversity::query()
                        ->whereNotNull('education_type')
                        ->distinct()
                        ->pluck('education_type', 'education_type')
                        ->all()),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Manage Content')
                    ->icon('heroicon-o-pencil-square'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('name')
            ->striped()
            ->paginationPageOptions([10, 25, 50])
            ->defaultPaginationPageOption(25);
    }
}
