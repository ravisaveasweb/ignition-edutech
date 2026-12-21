<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommonCourseContent extends Model
{
    protected $table = 'common_course_contents';

    protected $fillable = [
        'common_course_id',
        'content_type',
        'title',
        'subtitle',
        'description',
        'content_data',
        'image',
        'icon',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'content_data' => 'array',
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
