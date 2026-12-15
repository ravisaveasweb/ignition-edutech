<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecognitionUniversity extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'logo',
        'location',
        'education_type',
        'mode',
        'website',
        'short_description',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function recognitions(): HasMany
    {
        return $this->hasMany(UniversityRecognition::class);
    }
}