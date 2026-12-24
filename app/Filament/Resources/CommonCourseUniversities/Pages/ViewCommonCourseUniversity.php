<?php

namespace App\Filament\Resources\CommonCourseUniversities\Pages;

use App\Filament\Resources\CommonCourseUniversities\CommonCourseUniversityResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCommonCourseUniversity extends ViewRecord
{
    protected static string $resource = CommonCourseUniversityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
