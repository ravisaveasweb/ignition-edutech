<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommonCourseUniversity extends Model
{
    protected $table = 'common_course_university';

    protected $fillable = [
        'common_course_id',
        'university_name',
        'slug',
        'location',
        'state',
        'university_type',
        'recognition',
        'study_mode',
        'duration',
        'eligibility',
        'description',
        'logo',
        'website_url',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(
            CommonCourse::class,
            'common_course_id'
        );
    }
}
