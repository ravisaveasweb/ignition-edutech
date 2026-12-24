<?php

namespace App\Filament\Resources\CommonCourseDetails\Pages;

use App\Filament\Resources\CommonCourseDetails\CommonCourseDetailResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCommonCourseDetail extends ViewRecord
{
    protected static string $resource = CommonCourseDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
