<?php

namespace App\Filament\Resources\CommonCourses\Pages;

use App\Filament\Resources\CommonCourses\CommonCourseResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditCommonCourse extends EditRecord
{
    protected static string $resource = CommonCourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
