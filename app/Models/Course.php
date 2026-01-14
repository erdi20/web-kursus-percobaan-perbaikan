<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    protected $table = 'courses';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'short_description',
        'thumbnail',
        'price',
        'status',
        'created_by',
        'discount_price',
        'discount_end_date',
        'essay_weight',
        'quiz_weight',
        'attendance_weight',
        'min_attendance_percentage',
        'min_final_score',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
