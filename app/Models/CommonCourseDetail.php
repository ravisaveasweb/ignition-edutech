<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommonCourseDetail extends Model
{
    protected $table = 'common_course_details';

    protected $fillable = [
        'common_course_id',
        'overview',
        'eligibility',
        'admission_process',
        'syllabus_overview',
        'course_structure',
        'career_overview',
        'scope',
        'average_duration',
        'study_mode',
        'meta_title',
        'meta_description',
        'educational_qualification',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(
            CommonCourse::class,
            'common_course_id'
        );
    }
}
