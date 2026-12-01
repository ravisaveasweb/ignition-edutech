<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommonUniversityReview extends Model
{
    protected $fillable = [
        'common_university_id',
        'student_name',
        'program',
        'review',
        'rating',
        'student_image',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'rating' => 'decimal:1',
        'status' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function university(): BelongsTo
    {
        return $this->belongsTo(CommonUniversity::class, 'common_university_id');
    }
}