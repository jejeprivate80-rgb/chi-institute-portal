<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Enrollment extends Model
{
    protected $fillable = [
        'student_id', 'course_id', 'academic_year', 'semester', 'status',
        'final_score', 'grade', 'grade_points', 'registered_at',
    ];

    protected $casts = [
        'final_score' => 'float',
        'grade_points' => 'float',
        'registered_at' => 'datetime',
    ];

    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
    public function course(): BelongsTo { return $this->belongsTo(Course::class); }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'enrolled' => 'مسجّل',
            'passed' => 'ناجح',
            'failed' => 'راسب',
            'withdrawn' => 'منسحب',
            default => $this->status,
        };
    }
}
