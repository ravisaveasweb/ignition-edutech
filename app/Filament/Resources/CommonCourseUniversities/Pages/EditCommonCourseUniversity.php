<?php

namespace App\Filament\Resources\CommonCourseUniversities\Pages;

use App\Filament\Resources\CommonCourseUniversities\CommonCourseUniversityResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditCommonCourseUniversity extends EditRecord
{
    protected static string $resource = CommonCourseUniversityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
