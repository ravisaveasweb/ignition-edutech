<?php

namespace App\Filament\Resources\CommonUniversityContents;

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
use App\Filament\Resources\CommonUniversityContents\Pages\EditCommonUniversityContent;
use App\Filament\Resources\CommonUniversityContents\Pages\ListCommonUniversityContents;
use App\Filament\Resources\CommonUniversityContents\Tables\CommonUniversityContentsTable;
use App\Models\CommonUniversity;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CommonUniversityContentResource extends Resource
{
    protected static ?string $model = CommonUniversity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'University Content';

    protected static ?string $modelLabel = 'University Content';

    protected static ?string $pluralModelLabel = 'University Content';

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|\UnitEnum|null $navigationGroup = 'University Management';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('content_manager')
                ->label('Select Content Manager')
                ->placeholder('Choose a content manager')
                ->options([
                    'recognitions' => 'University Recognitions',
                    'specializations' => 'University Specializations',
                    'benefits' => 'University Benefits',
                    'learningFeatures' => 'Learning Features',
                    'admissionSteps' => 'Admission Steps',
                    'documents' => 'University Documents',
                    'careerRoles' => 'Career Opportunities',
                    'statistics' => 'University Statistics',
                    'reviews' => 'University Reviews',
                    'faqs' => 'Frequently Asked Questions',
                ])
                ->searchable()
                ->live()
                ->required()
                ->dehydrated(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return CommonUniversityContentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RecognitionsRelationManager::class,
            SpecializationsRelationManager::class,
            BenefitsRelationManager::class,
            LearningFeaturesRelationManager::class,
            AdmissionStepsRelationManager::class,
            DocumentsRelationManager::class,
            CareerRolesRelationManager::class,
            StatisticsRelationManager::class,
            ReviewsRelationManager::class,
            FaqsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCommonUniversityContents::route('/'),
            'edit' => EditCommonUniversityContent::route('/{record}/edit'),
        ];
    }
}
