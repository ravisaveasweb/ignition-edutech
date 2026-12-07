<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndiaScholarshipDataset extends Model
{
    /**
     * Database table name.
     */
    protected $table = 'scholarship_dataset';

    /**
     * Allow mass assignment of dataset columns.
     */
    protected $guarded = [];

    /**
     * Column data types.
     */
    protected $casts = [
        'outcome' => 'integer',
    ];
}
