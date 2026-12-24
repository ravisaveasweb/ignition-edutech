<?php

namespace App\Filament\Resources\CommonCourseDetails\Pages;

use App\Filament\Resources\CommonCourseDetails\CommonCourseDetailResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditCommonCourseDetail extends EditRecord
{
    protected static string $resource = CommonCourseDetailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
