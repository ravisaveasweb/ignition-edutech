<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CommonCourse extends Model
{
    protected $table = 'common_courses';

    protected $fillable = [
        'name',
        'short_name',
        'full_form',
        'slug',
        'category',
        'level',
        'duration',
        'mode',
        'description',
        'overview',
        'image',
        'tags',
        'is_popular',
        'status',
        'sort_order',
        'eligibility',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'is_popular' => 'boolean',
            'status' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function universities(): HasMany
    {
        return $this->hasMany(
            CommonCourseUniversity::class,
            'common_course_id'
        );
    }

    public function details(): HasOne
    {
        return $this->hasOne(
            CommonCourseDetail::class,
            'common_course_id'
        );
    }

    public function contents(): HasMany
    {
        return $this->hasMany(
            CommonCourseContent::class,
            'common_course_id'
        );
    }
}
