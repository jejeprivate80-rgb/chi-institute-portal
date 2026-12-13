<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseSchedule extends Model
{
    protected $fillable = ['course_id', 'day', 'time_slot_id', 'room_id', 'doctor_id', 'kind', 'created_by'];

    public const DAYS = [1 => 'الأحد', 2 => 'الاثنين', 3 => 'الثلاثاء', 4 => 'الأربعاء', 5 => 'الخميس'];

    public function course(): BelongsTo { return $this->belongsTo(Course::class); }
    public function room(): BelongsTo { return $this->belongsTo(Room::class); }
    public function slot(): BelongsTo { return $this->belongsTo(TimeSlot::class, 'time_slot_id'); }
    public function doctor(): BelongsTo { return $this->belongsTo(User::class, 'doctor_id'); }

    public static function dayName(int $day): string
    {
        return self::DAYS[$day] ?? '—';
    }
}
