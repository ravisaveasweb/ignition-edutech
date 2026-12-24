<?php

namespace App\Filament\Resources\CommonCourseContents\Pages;

use App\Filament\Resources\CommonCourseContents\CommonCourseContentResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCommonCourseContent extends ViewRecord
{
    protected static string $resource = CommonCourseContentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
