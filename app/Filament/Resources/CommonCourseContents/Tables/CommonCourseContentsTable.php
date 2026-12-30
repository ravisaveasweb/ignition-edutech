<?php

namespace App\Filament\Resources\CommonCourseContents\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
// use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;


class CommonCourseContentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order', 'asc')
            ->extraAttributes([
                'class' => 'ign-course-contents-table-scope',
            ])

            ->columns([

                TextColumn::make('course.name')
                    ->label('Course')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('content_type')
                    ->label('Content Type')
                    ->badge()
                    ->searchable()
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Content Title')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn($record) => $record->subtitle),

                // ImageColumn::make('image')
                //     ->label('Image')
                //     ->disk('public')
                //     ->square()
                //     ->size(45),

                TextColumn::make('icon')
                    ->label('Icon')
                    ->formatStateUsing(
                        fn($state) => filled($state)
                            ? new HtmlString(
                                '<i class="fa-solid ' . e($state) . '" style="font-size: 18px;"></i>'
                            )
                            : '-'
                    )
                    ->alignCenter()
                    ->placeholder('-')
                    ->toggleable(),

                IconColumn::make('status')
                    ->label('Status')
                    ->boolean(),

                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),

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

                SelectFilter::make('content_type')
                    ->label('Content Type')
                    ->options([
                        'overview' => 'Course Overview',
                        'specializations' => 'Specializations',
                        'syllabus' => 'Syllabus & Subjects',
                        'eligibility' => 'Eligibility',
                        'admission' => 'Admission Process',
                        'career' => 'Career Opportunities',
                        'scope' => 'Career Scope',
                        'faq' => 'Frequently Asked Questions',
                        'other' => 'Other',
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
