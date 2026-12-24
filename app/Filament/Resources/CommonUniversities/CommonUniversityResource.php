<?php

namespace App\Filament\Resources\CommonUniversities;

use App\Filament\Resources\CommonUniversities\Pages\CreateCommonUniversity;
use App\Filament\Resources\CommonUniversities\Pages\EditCommonUniversity;
use App\Filament\Resources\CommonUniversities\Pages\ListCommonUniversities;
use App\Filament\Resources\CommonUniversities\Schemas\CommonUniversityForm;
use App\Filament\Resources\CommonUniversities\Tables\CommonUniversitiesTable;
use App\Models\CommonUniversity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CommonUniversityResource extends Resource
{
    protected static ?string $model = CommonUniversity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $navigationLabel = 'Common Universities';

    protected static ?string $modelLabel = 'Common University';

    protected static ?string $pluralModelLabel = 'Common Universities';

    protected static string|\UnitEnum|null $navigationGroup = 'University Management';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return CommonUniversityForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CommonUniversitiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCommonUniversities::route('/'),
            'create' => CreateCommonUniversity::route('/create'),
            'edit' => EditCommonUniversity::route('/{record}/edit'),
        ];
    }
}
