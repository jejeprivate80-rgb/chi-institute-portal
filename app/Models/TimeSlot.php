<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    protected $fillable = ['label', 'start_time', 'end_time', 'position', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
