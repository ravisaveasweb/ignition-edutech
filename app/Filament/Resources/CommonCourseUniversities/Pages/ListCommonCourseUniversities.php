<?php

namespace App\Filament\Resources\CommonCourseUniversities\Pages;

use App\Filament\Resources\CommonCourseUniversities\CommonCourseUniversityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCommonCourseUniversities extends ListRecords
{
    protected static string $resource = CommonCourseUniversityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
