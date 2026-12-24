<?php

namespace App\Filament\Resources\CommonCourses\Pages;

use App\Filament\Resources\CommonCourses\CommonCourseResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCommonCourses extends ListRecords
{
    protected static string $resource = CommonCourseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
