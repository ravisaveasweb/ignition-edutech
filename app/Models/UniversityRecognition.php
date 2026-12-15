<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UniversityRecognition extends Model
{
    protected $fillable = [
        'recognition_university_id',
        'recognition_authority_id',
        'title',
        'description',
        'academic_session',
        'reference_number',
        'valid_from',
        'valid_until',
        'verification_status',
        'verification_url',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'valid_from' => 'date',
        'valid_until' => 'date',
        'status' => 'boolean',
    ];

    public function university(): BelongsTo
    {
        return $this->belongsTo(RecognitionUniversity::class, 'recognition_university_id');
    }

    public function authority(): BelongsTo
    {
        return $this->belongsTo(RecognitionAuthority::class, 'recognition_authority_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(RecognitionDocument::class);
    }
}