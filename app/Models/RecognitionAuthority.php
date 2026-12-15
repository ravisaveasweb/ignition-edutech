<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecognitionAuthority extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'short_name',
        'description',
        'logo',
        'website',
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