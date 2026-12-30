<?php

namespace App\Filament\Widgets;

use App\Models\Enquiry;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentEnquiries extends TableWidget
{
    protected static ?int $sort = 30;

    protected int | string | array $columnSpan = 'full';

    protected function getTableHeading(): string
    {
        return 'Recent Student Enquiries';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(fn (): Builder => Enquiry::query()->latest('created_at'))
            ->columns([
                TextColumn::make('name')
                    ->label('Student Name')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->color('primary'),

                TextColumn::make('email')
                    ->label('Email Address')
                    ->searchable()
                    ->copyable()
                    ->toggleable(),

                TextColumn::make('mobile')
                    ->label('Mobile Number')
                    ->searchable()
                    ->copyable(),

                TextColumn::make('program')
                    ->label('Program')
                    ->placeholder('Not specified')
                    ->limit(25),

                TextColumn::make('enquiry_type')
                    ->label('Enquiry Type')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Study India' => 'success',
                        'Study Abroad' => 'info',
                        'Counselling' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Submitted On')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([5, 10, 15])
            ->defaultPaginationPageOption(5);
    }
}
