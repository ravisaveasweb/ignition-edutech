<?php

namespace App\Filament\Resources\CommonUniversityPrograms;

use App\Filament\Resources\CommonUniversityPrograms\Pages\CreateCommonUniversityProgram;
use App\Filament\Resources\CommonUniversityPrograms\Pages\EditCommonUniversityProgram;
use App\Filament\Resources\CommonUniversityPrograms\Pages\ListCommonUniversityPrograms;
use App\Filament\Resources\CommonUniversityPrograms\Schemas\CommonUniversityProgramForm;
use App\Filament\Resources\CommonUniversityPrograms\Tables\CommonUniversityProgramsTable;
use App\Models\CommonUniversityProgram;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CommonUniversityProgramResource extends Resource
{
    protected static ?string $model = CommonUniversityProgram::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static ?string $navigationLabel = 'University Programs';

    protected static ?string $modelLabel = 'University Program';

    protected static ?string $pluralModelLabel = 'University Programs';

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|\UnitEnum|null $navigationGroup = 'University Management';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return CommonUniversityProgramForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CommonUniversityProgramsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCommonUniversityPrograms::route('/'),
            'create' => CreateCommonUniversityProgram::route('/create'),
            'edit' => EditCommonUniversityProgram::route('/{record}/edit'),
        ];
    }
}
