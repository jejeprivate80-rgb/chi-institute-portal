<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sheet extends Model
{
    protected $fillable = [
        'course_id', 'created_by', 'title', 'description', 'file_path', 'file_name',
        'file_size', 'max_score', 'due_at', 'is_published',
    ];

    protected $casts = ['due_at' => 'datetime', 'is_published' => 'boolean'];

    public function course(): BelongsTo { return $this->belongsTo(Course::class); }
    public function author(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function submissions(): HasMany { return $this->hasMany(Submission::class); }
}
