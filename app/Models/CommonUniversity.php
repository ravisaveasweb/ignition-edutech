<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CommonUniversity extends Model
{
 protected $fillable = [
    'name',
    'slug',
    'logo',
    'hero_image', // Add this
    'about_image',
    'education_type',
    'short_description',
    'established_year',
    'location',
    'mode',
    'program_count',
    'about_title',
    'about_intro',
    'about_content',
    'why_title',
    'why_intro',
    'guide_content',
    'seo_title',
    'seo_description',
    'status',
    'sort_order',
];

    protected $casts = [
        'established_year' => 'integer',
        'status' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function programs(): HasMany
    {
        return $this->hasMany(CommonUniversityProgram::class)
            ->where('status', true)
            ->orderBy('sort_order');
    }

    public function recognitions(): HasMany
    {
        return $this->hasMany(CommonUniversityRecognition::class)
            ->where('status', true)
            ->orderBy('sort_order');
    }

    public function specializations(): HasMany
    {
        return $this->hasMany(CommonUniversitySpecialization::class)
            ->where('status', true)
            ->orderBy('sort_order');
    }

    public function admissionSteps(): HasMany
    {
        return $this->hasMany(CommonUniversityAdmissionStep::class)
            ->where('status', true)
            ->orderBy('sort_order');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CommonUniversityDocument::class)
            ->where('status', true)
            ->orderBy('sort_order');
    }

    public function learningFeatures(): HasMany
    {
        return $this->hasMany(CommonUniversityLearningFeature::class)
            ->where('status', true)
            ->orderBy('sort_order');
    }

    public function careerRoles(): HasMany
    {
        return $this->hasMany(CommonUniversityCareerRole::class)
            ->where('status', true)
            ->orderBy('sort_order');
    }

    public function statistics(): HasMany
    {
        return $this->hasMany(CommonUniversityStatistic::class)
            ->where('status', true)
            ->orderBy('sort_order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(CommonUniversityReview::class)
            ->where('status', true)
            ->orderBy('sort_order');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(CommonUniversityFaq::class)
            ->where('status', true)
            ->orderBy('sort_order');
    }

    public function benefits(): HasMany
    {
        return $this->hasMany(CommonUniversityBenefit::class)
            ->where('status', true)
            ->orderBy('sort_order');
    }
}