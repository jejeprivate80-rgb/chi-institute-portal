<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Submission extends Model
{
    protected $fillable = [
        'sheet_id', 'student_id', 'file_path', 'file_name', 'file_size',
        'submitted_at', 'score', 'feedback', 'status',
    ];

    protected $casts = ['submitted_at' => 'datetime', 'score' => 'float'];

    public function sheet(): BelongsTo { return $this->belongsTo(Sheet::class); }
    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
}
