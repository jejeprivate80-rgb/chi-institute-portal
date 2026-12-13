<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'username', 'email', 'password', 'role', 'phone', 'national_id',
        'department_id', 'year_level', 'group_code', 'student_id', 'job_title',
        'office_ar', 'is_active', 'must_set_password', 'setup_token',
        'setup_token_expires_at', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token', 'setup_token'];

    protected $casts = [
        'setup_token_expires_at' => 'datetime',
        'last_login_at' => 'datetime',
        'is_active' => 'boolean',
        'must_set_password' => 'boolean',
    ];

    /**
     * Name of the column used as the login identifier.
     * Renamed from username() so it no longer shadows the username attribute.
     */
    public static function authField(): string
    {
        return 'username';
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }

    public function taughtCourses(): HasMany
    {
        return $this->hasMany(Course::class, 'doctor_id');
    }

    public function assistedCourses(): HasMany
    {
        return $this->hasMany(Course::class, 'assistant_id');
    }

    public function isStudent(): bool { return $this->role === 'student'; }
    public function isDoctor(): bool { return $this->role === 'doctor'; }
    public function isAssistant(): bool { return $this->role === 'assistant'; }
    public function isAdmin(): bool { return $this->role === 'admin'; }

    public function roleLabel(): string
    {
        return match ($this->role) {
            'student' => 'طالب',
            'doctor' => 'دكتور',
            'assistant' => 'معيد',
            'admin' => 'مسؤول',
            default => $this->role,
        };
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/u', trim($this->name));
        $first = mb_substr($parts[0] ?? '', 0, 1);
        $second = mb_substr($parts[1] ?? '', 0, 1);
        return $first . $second;
    }

    /** Courses this account is responsible for (doctor or assistant). */
    public function ownedCourses()
    {
        return $this->isAssistant()
            ? Course::where('assistant_id', $this->id)
            : Course::where('doctor_id', $this->id);
    }
}
