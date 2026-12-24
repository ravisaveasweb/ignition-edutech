<?php

namespace App\Filament\Resources\CommonUniversityContents\Pages;

use App\Filament\Resources\CommonUniversityContents\CommonUniversityContentResource;
use App\Filament\Resources\CommonUniversities\RelationManagers\AdmissionStepsRelationManager;
use App\Filament\Resources\CommonUniversities\RelationManagers\BenefitsRelationManager;
use App\Filament\Resources\CommonUniversities\RelationManagers\CareerRolesRelationManager;
use App\Filament\Resources\CommonUniversities\RelationManagers\DocumentsRelationManager;
use App\Filament\Resources\CommonUniversities\RelationManagers\FaqsRelationManager;
use App\Filament\Resources\CommonUniversities\RelationManagers\LearningFeaturesRelationManager;
use App\Filament\Resources\CommonUniversities\RelationManagers\RecognitionsRelationManager;
use App\Filament\Resources\CommonUniversities\RelationManagers\ReviewsRelationManager;
use App\Filament\Resources\CommonUniversities\RelationManagers\SpecializationsRelationManager;
use App\Filament\Resources\CommonUniversities\RelationManagers\StatisticsRelationManager;
use Filament\Resources\Pages\EditRecord;

class EditCommonUniversityContent extends EditRecord
{
    protected static string $resource = CommonUniversityContentResource::class;

    public function getRelationManagers(): array
    {
        $selected = $this->data['content_manager'] ?? null;

        if (! $selected) {
            return [];
        }

        $managers = [
            'recognitions' => RecognitionsRelationManager::class,
            'specializations' => SpecializationsRelationManager::class,
            'benefits' => BenefitsRelationManager::class,
            'learningFeatures' => LearningFeaturesRelationManager::class,
            'admissionSteps' => AdmissionStepsRelationManager::class,
            'documents' => DocumentsRelationManager::class,
            'careerRoles' => CareerRolesRelationManager::class,
            'statistics' => StatisticsRelationManager::class,
            'reviews' => ReviewsRelationManager::class,
            'faqs' => FaqsRelationManager::class,
        ];

        return isset($managers[$selected])
            ? [$managers[$selected]]
            : [];
    }

    protected function getFormActions(): array
    {
        return [];
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
