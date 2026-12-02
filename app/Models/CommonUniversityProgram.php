<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommonUniversityProgram extends Model
{
    protected $fillable = [
        'common_university_id',
        'name',
        'slug',
        'category',
        'level',
        'mode',
        'duration',
        'eligibility',
        'fee',
        'description',
        'url',
        'status',
        'image',
        'sort_order',
    ];

    protected $casts = [
        'fee' => 'decimal:2',
        'status' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function university(): BelongsTo
    {
        return $this->belongsTo(CommonUniversity::class, 'common_university_id');
    }
}