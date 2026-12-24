<?php

namespace App\Filament\Resources\CommonCourseUniversities;

use App\Filament\Resources\CommonCourseUniversities\Pages\CreateCommonCourseUniversity;
use App\Filament\Resources\CommonCourseUniversities\Pages\EditCommonCourseUniversity;
use App\Filament\Resources\CommonCourseUniversities\Pages\ListCommonCourseUniversities;
use App\Filament\Resources\CommonCourseUniversities\Pages\ViewCommonCourseUniversity;
use App\Filament\Resources\CommonCourseUniversities\Schemas\CommonCourseUniversityForm;
use App\Filament\Resources\CommonCourseUniversities\Schemas\CommonCourseUniversityInfolist;
use App\Filament\Resources\CommonCourseUniversities\Tables\CommonCourseUniversitiesTable;
use App\Models\CommonCourseUniversity;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CommonCourseUniversityResource extends Resource
{
    protected static ?string $model = CommonCourseUniversity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    protected static ?string $navigationLabel = 'Course Universities';

    protected static string|\UnitEnum|null $navigationGroup = 'Academics Course Management';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'university_name';

    public static function form(Schema $schema): Schema
    {
        return CommonCourseUniversityForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CommonCourseUniversityInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CommonCourseUniversitiesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCommonCourseUniversities::route('/'),
            'create' => CreateCommonCourseUniversity::route('/create'),
            'view' => ViewCommonCourseUniversity::route('/{record}'),
            'edit' => EditCommonCourseUniversity::route('/{record}/edit'),
        ];
    }
}
