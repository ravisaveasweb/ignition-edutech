<?php

namespace App\Filament\Resources\CommonCourses;

use App\Filament\Resources\CommonCourses\Pages\CreateCommonCourse;
use App\Filament\Resources\CommonCourses\Pages\EditCommonCourse;
use App\Filament\Resources\CommonCourses\Pages\ListCommonCourses;
use App\Filament\Resources\CommonCourses\Pages\ViewCommonCourse;
use App\Filament\Resources\CommonCourses\RelationManagers\DetailsRelationManager;
use App\Filament\Resources\CommonCourses\RelationManagers\UniversitiesRelationManager;
use App\Filament\Resources\CommonCourses\RelationManagers\ContentsRelationManager;
use App\Filament\Resources\CommonCourses\Schemas\CommonCourseForm;
use App\Filament\Resources\CommonCourses\Schemas\CommonCourseInfolist;
use App\Filament\Resources\CommonCourses\Tables\CommonCoursesTable;
use App\Models\CommonCourse;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CommonCourseResource extends Resource
{
    protected static ?string $model = CommonCourse::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?string $navigationLabel = 'Common Courses';

    protected static string|\UnitEnum|null $navigationGroup = 'Academics Course Management';
    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CommonCourseForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CommonCourseInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CommonCoursesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            UniversitiesRelationManager::class,
            ContentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCommonCourses::route('/'),
            'create' => CreateCommonCourse::route('/create'),
            'view' => ViewCommonCourse::route('/{record}'),
            'edit' => EditCommonCourse::route('/{record}/edit'),
        ];
    }
}