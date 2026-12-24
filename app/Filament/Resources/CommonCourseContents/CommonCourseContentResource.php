<?php

namespace App\Filament\Resources\CommonCourseContents;

use App\Filament\Resources\CommonCourseContents\Pages\CreateCommonCourseContent;
use App\Filament\Resources\CommonCourseContents\Pages\EditCommonCourseContent;
use App\Filament\Resources\CommonCourseContents\Pages\ListCommonCourseContents;
use App\Filament\Resources\CommonCourseContents\Pages\ViewCommonCourseContent;
use App\Filament\Resources\CommonCourseContents\Schemas\CommonCourseContentForm;
use App\Filament\Resources\CommonCourseContents\Schemas\CommonCourseContentInfolist;
use App\Filament\Resources\CommonCourseContents\Tables\CommonCourseContentsTable;
use App\Models\CommonCourseContent;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CommonCourseContentResource extends Resource
{
    protected static ?string $model = CommonCourseContent::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Course Contents';

    protected static string|\UnitEnum|null $navigationGroup = 'Academics Course Management';

    protected static ?int $navigationSort = 4;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return CommonCourseContentForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CommonCourseContentInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CommonCourseContentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCommonCourseContents::route('/'),
            'create' => CreateCommonCourseContent::route('/create'),
            'view' => ViewCommonCourseContent::route('/{record}'),
            'edit' => EditCommonCourseContent::route('/{record}/edit'),
        ];
    }
}
