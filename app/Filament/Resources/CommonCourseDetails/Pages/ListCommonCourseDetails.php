<?php

namespace App\Filament\Resources\CommonCourseDetails\Pages;

use App\Filament\Resources\CommonCourseDetails\CommonCourseDetailResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCommonCourseDetails extends ListRecords
{
    protected static string $resource = CommonCourseDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
