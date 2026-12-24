<?php

namespace App\Filament\Resources\CommonCourseContents\Pages;

use App\Filament\Resources\CommonCourseContents\CommonCourseContentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCommonCourseContents extends ListRecords
{
    protected static string $resource = CommonCourseContentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
