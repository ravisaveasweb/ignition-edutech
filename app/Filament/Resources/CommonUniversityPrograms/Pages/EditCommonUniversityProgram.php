<?php

namespace App\Filament\Resources\CommonUniversityPrograms\Pages;

use App\Filament\Resources\CommonUniversityPrograms\CommonUniversityProgramResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCommonUniversityProgram extends EditRecord
{
    protected static string $resource = CommonUniversityProgramResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
