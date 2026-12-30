<?php

namespace App\Filament\Resources\CommonCourses\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class CommonCoursesTable
{
    public static function configure(Table $table): Table
    {

        return $table
            ->defaultSort('sort_order', 'asc')

            ->extraAttributes([
                'class' => 'ign-common-courses-table-scope',
            ])


            ->columns([


                // ImageColumn::make('image')
                //     ->label('Image')
                //     ->getStateUsing(fn($record) => $record->image
                //         ? asset($record->image)
                //         : null)
                //     ->size(55)
                //     ->square(),



                ImageColumn::make('image')
                    ->label('Image')
                    ->getStateUsing(function ($record) {
                        if (!$record->image) {
                            return null;
                        }

                        // Existing images inside public/img/
                        if (str_starts_with($record->image, 'img/')) {
                            return asset($record->image);
                        }

                        // Images stored inside storage/app/public/
                        return asset('storage/' . ltrim(
                            str_replace('storage/', '', $record->image),
                            '/'
                        ));
                    })
                    ->size(55)
                    ->square()
                    ->url(fn($record) => route('ignition-courses.show', [
                        'slug' => $record->slug,
                    ]))
                    ->openUrlInNewTab(),


                TextColumn::make('name')
                    ->label('Course Name')
                    ->searchable()
                    ->sortable()
                    ->searchable(query: function ($query, string $search) {
                        $query->where(function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('short_name', 'like', "%{$search}%")
                                ->orWhere('full_form', 'like', "%{$search}%");
                        });
                    })
                    ->description(fn($record) => $record->short_name)
                    ->url(fn($record) => route('ignition-courses.show', [
                        'slug' => $record->slug,
                    ]))
                    ->openUrlInNewTab(),

                TextColumn::make('category')
                    ->searchable()
                    ->sortable()
                    ->badge(),

                TextColumn::make('level')
                    ->label('Level')
                    ->searchable()
                    ->badge(),

                TextColumn::make('duration')
                    ->sortable(),

                TextColumn::make('mode')
                    ->label('Study Mode')
                    ->badge(),

                IconColumn::make('is_popular')
                    ->label('Popular')
                    ->boolean(),

                IconColumn::make('status')
                    ->label('Status')
                    ->boolean(),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])

            ->filters([

                SelectFilter::make('status')
                    ->options([
                        1 => 'Active',
                        0 => 'Inactive',
                    ]),

                SelectFilter::make('is_popular')
                    ->label('Popular Courses')
                    ->options([
                        1 => 'Popular',
                        0 => 'Not Popular',
                    ]),

                SelectFilter::make('category')
                    ->options(fn() => \App\Models\CommonCourse::query()
                        ->whereNotNull('category')
                        ->distinct()
                        ->orderBy('category')
                        ->pluck('category', 'category')
                        ->all()),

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
