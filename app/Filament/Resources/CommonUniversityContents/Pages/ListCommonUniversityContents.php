<?php

namespace App\Filament\Resources\CommonUniversityContents\Pages;

use App\Filament\Resources\CommonUniversityContents\CommonUniversityContentResource;
use Filament\Resources\Pages\ListRecords;

class ListCommonUniversityContents extends ListRecords
{
    protected static string $resource = CommonUniversityContentResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
