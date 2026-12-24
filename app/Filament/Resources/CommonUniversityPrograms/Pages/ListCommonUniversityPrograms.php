<?php

namespace App\Filament\Resources\CommonUniversityPrograms\Pages;

use App\Filament\Resources\CommonUniversityPrograms\CommonUniversityProgramResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCommonUniversityPrograms extends ListRecords
{
    protected static string $resource = CommonUniversityProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
