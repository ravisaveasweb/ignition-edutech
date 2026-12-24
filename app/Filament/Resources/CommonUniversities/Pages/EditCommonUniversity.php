<?php

namespace App\Filament\Resources\CommonUniversities\Pages;

use App\Filament\Resources\CommonUniversities\CommonUniversityResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCommonUniversity extends EditRecord
{
    protected static string $resource = CommonUniversityResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
