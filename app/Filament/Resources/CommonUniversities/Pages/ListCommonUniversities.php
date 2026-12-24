<?php

namespace App\Filament\Resources\CommonUniversities\Pages;

use App\Filament\Resources\CommonUniversities\CommonUniversityResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCommonUniversities extends ListRecords
{
    protected static string $resource = CommonUniversityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add University'),
        ];
    }
}
