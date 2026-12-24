<?php

namespace App\Filament\Resources\CommonCourses\Pages;

use App\Filament\Resources\CommonCourses\CommonCourseResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCommonCourse extends ViewRecord
{
    protected static string $resource = CommonCourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
