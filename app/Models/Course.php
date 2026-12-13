<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'department_id', 'year_level', 'code', 'name_ar', 'name_en', 'credits',
        'is_project', 'semester', 'doctor_id', 'assistant_id', 'description_ar',
    ];

    protected $casts = ['is_project' => 'boolean'];

    public function department(): BelongsTo { return $this->belongsTo(Department::class); }
    public function doctor(): BelongsTo { return $this->belongsTo(User::class, 'doctor_id'); }

    public function schedules(): HasMany { return $this->hasMany(CourseSchedule::class); }
    public function assistant(): BelongsTo { return $this->belongsTo(User::class, 'assistant_id'); }
    public function enrollments(): HasMany { return $this->hasMany(Enrollment::class); }
    public function sheets(): HasMany { return $this->hasMany(Sheet::class); }
    public function sessions(): HasMany { return $this->hasMany(AttendanceSession::class); }

    public function prerequisites(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_prerequisites', 'course_id', 'prerequisite_id');
    }

    public function dependents(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_prerequisites', 'prerequisite_id', 'course_id');
    }

    public function scopeForDoctor($query, int $doctorId)
    {
        return $query->where('doctor_id', $doctorId);
    }
}
