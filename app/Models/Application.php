<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Application extends Model
{
    protected $fillable = [
        'full_name', 'nomination_card', 'national_id', 'phone', 'email', 'birth_date',
        'gender', 'department_id', 'high_school', 'high_school_grade', 'address',
        'status', 'admin_note', 'reviewed_by', 'reviewed_at', 'user_id',
        'generated_username', 'generated_student_id',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'reviewed_at' => 'datetime',
        'high_school_grade' => 'float',
    ];

    public function department(): BelongsTo { return $this->belongsTo(Department::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
