<?php

namespace App\Filament\Resources\CommonCourseDetails;

use App\Filament\Resources\CommonCourseDetails\Pages\CreateCommonCourseDetail;
use App\Filament\Resources\CommonCourseDetails\Pages\EditCommonCourseDetail;
use App\Filament\Resources\CommonCourseDetails\Pages\ListCommonCourseDetails;
use App\Filament\Resources\CommonCourseDetails\Pages\ViewCommonCourseDetail;
use App\Filament\Resources\CommonCourseDetails\Schemas\CommonCourseDetailForm;
use App\Filament\Resources\CommonCourseDetails\Schemas\CommonCourseDetailInfolist;
use App\Filament\Resources\CommonCourseDetails\Tables\CommonCourseDetailsTable;
use App\Models\CommonCourseDetail;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CommonCourseDetailResource extends Resource
{
    protected static ?string $model = CommonCourseDetail::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $navigationLabel = 'Course Details';

    protected static string|\UnitEnum|null $navigationGroup = 'Academics Course Management';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'common_course_id';

    public static function form(Schema $schema): Schema
    {
        return CommonCourseDetailForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return CommonCourseDetailInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CommonCourseDetailsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCommonCourseDetails::route('/'),
            'create' => CreateCommonCourseDetail::route('/create'),
            'view' => ViewCommonCourseDetail::route('/{record}'),
            'edit' => EditCommonCourseDetail::route('/{record}/edit'),
        ];
    }
}