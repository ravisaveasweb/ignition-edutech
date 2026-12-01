<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommonUniversityStatistic extends Model
{
    protected $fillable = [
        'common_university_id',
        'value',
        'label',
        'icon',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'status' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function university(): BelongsTo
    {
        return $this->belongsTo(CommonUniversity::class, 'common_university_id');
    }
}