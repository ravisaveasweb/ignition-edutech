<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecognitionDocument extends Model
{
    protected $fillable = [
        'university_recognition_id',
        'title',
        'document_type',
        'file_path',
        'document_url',
        'issued_at',
        'expires_at',
        'description',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'issued_at' => 'date',
        'expires_at' => 'date',
        'status' => 'boolean',
    ];

    public function recognition(): BelongsTo
    {
        return $this->belongsTo(UniversityRecognition::class, 'university_recognition_id');
    }
}