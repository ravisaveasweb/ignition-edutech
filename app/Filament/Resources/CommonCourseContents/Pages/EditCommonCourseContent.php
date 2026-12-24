<?php

namespace App\Filament\Resources\CommonCourseContents\Pages;

use App\Filament\Resources\CommonCourseContents\CommonCourseContentResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditCommonCourseContent extends EditRecord
{
    protected static string $resource = CommonCourseContentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
