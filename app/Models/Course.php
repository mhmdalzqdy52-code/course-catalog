<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    protected $fillable = ['instructor_id', 'code', 'title', 'description', 'credits', 'is_open'];

    protected $casts = [
        'is_open' => 'boolean',
        'credits' => 'integer',
    ];

    /**
     * Each course belongs to one instructor (courses.instructor_id).
     */
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }
}
