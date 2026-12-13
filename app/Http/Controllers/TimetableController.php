<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseSchedule;
use App\Models\Enrollment;
use App\Models\Room;
use App\Models\TimeSlot;
use Illuminate\Http\Request;

class TimetableController extends Controller
{
    /** Admin: the editor for every course. */
    public function admin()
    {
        $courses = Course::with(['department', 'doctor', 'assistant', 'schedules.slot', 'schedules.room'])
            ->orderBy('department_id')->orderBy('year_level')->orderBy('code')->get();

        return view('admin.timetable', [
            'courses' => $courses->groupBy(fn ($c) => $c->department->name_ar ?? '—'),
            'rooms' => Room::where('is_active', true)->orderBy('name')->get(),
            'slots' => TimeSlot::where('is_active', true)->orderBy('position')->get(),
            'days' => CourseSchedule::DAYS,
            'doctors' => \App\Models\User::where('role', 'doctor')->orderBy('name')->get(),
            'scheduled' => CourseSchedule::count(),
            'total' => $courses->count(),
        ]);
    }

    /** Admin: set or change one course's lecture. */
    public function save(Request $request, Course $course)
    {
        $data = $request->validate([
            'day' => ['required', 'integer', 'between:1,5'],
            'time_slot_id' => ['required', 'exists:time_slots,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'doctor_id' => ['nullable', 'exists:users,id'],
        ]);

        $doctorId = $data['doctor_id'] ?: $course->doctor_id;

        // room taken?
        $roomClash = CourseSchedule::with('course')
            ->where('day', $data['day'])->where('time_slot_id', $data['time_slot_id'])
            ->where('room_id', $data['room_id'])->where('course_id', '!=', $course->id)->first();
        if ($roomClash) {
            return back()->withErrors(['timetable' => 'هذه القاعة محجوزة في هذا اليوم وهذا الوقت لمقرر ' . $roomClash->course->name_ar . '.']);
        }

        // doctor taken?
        if ($doctorId) {
            $doctorClash = CourseSchedule::with(['course', 'doctor'])
                ->where('day', $data['day'])->where('time_slot_id', $data['time_slot_id'])
                ->where('doctor_id', $doctorId)->where('course_id', '!=', $course->id)->first();
            if ($doctorClash) {
                return back()->withErrors(['timetable' => 'الدكتور ' . $doctorClash->doctor->name . ' لديه محاضرة أخرى في هذا الوقت (' . $doctorClash->course->name_ar . ').']);
            }
        }

        CourseSchedule::updateOrCreate(
            ['course_id' => $course->id, 'kind' => 'lecture'],
            [
                'day' => $data['day'],
                'time_slot_id' => $data['time_slot_id'],
                'room_id' => $data['room_id'],
                'doctor_id' => $doctorId,
                'created_by' => auth()->id(),
            ]
        );

        return back()->with('ok', 'تم حفظ موعد ' . $course->name_ar . '.');
    }

    public function clear(Course $course)
    {
        CourseSchedule::where('course_id', $course->id)->delete();

        return back()->with('ok', 'تم حذف موعد ' . $course->name_ar . '.');
    }

    /**
     * Auto-generate the whole week: courses of the same department and year get
     * different slots so no student of that year has two lectures at once, and no
     * room or doctor is ever double-booked.
     */
    public function generate()
    {
        CourseSchedule::query()->delete();

        $rooms = Room::where('is_active', true)->orderBy('id')->pluck('id')->all();
        $slots = TimeSlot::where('is_active', true)->orderBy('position')->pluck('id')->all();
        if (! $rooms || ! $slots) {
            return back()->withErrors(['timetable' => 'أضف قاعات وفترات زمنية أولاً.']);
        }

        $pairs = [];
        foreach (array_keys(CourseSchedule::DAYS) as $day) {
            foreach ($slots as $slot) {
                $pairs[] = [$day, $slot];
            }
        }

        $courses = Course::orderBy('department_id')->orderBy('year_level')->orderBy('code')->get()
            ->groupBy(fn ($c) => $c->department_id . '-' . $c->year_level);

        $roomBusy = [];
        $doctorBusy = [];
        $made = 0;
        $unplaced = [];

        foreach ($courses as $group) {
            $used = [];
            $base = 0;
            $j = 0;
            foreach ($group as $course) {
                $placed = false;
                $count = count($pairs);
                // stride 7 over 30 (day, slot) pairs keeps the courses of one year on
                // different days and different times instead of stacking them
                for ($k = 0; $k < $count; $k++) {
                    $idx = ($base + $j * 7 + $k) % $count;
                    [$day, $slot] = $pairs[$idx];
                    $pairKey = $day . '-' . $slot;
                    if (isset($used[$pairKey])) {
                        continue;
                    }
                    if (isset($doctorBusy[$course->doctor_id][$pairKey])) {
                        continue;
                    }
                    $freeRoom = null;
                    foreach ($rooms as $roomId) {
                        if (! isset($roomBusy[$pairKey][$roomId])) { $freeRoom = $roomId; break; }
                    }
                    if (! $freeRoom) {
                        continue;
                    }
                    CourseSchedule::create([
                        'course_id' => $course->id,
                        'day' => $day,
                        'time_slot_id' => $slot,
                        'room_id' => $freeRoom,
                        'doctor_id' => $course->doctor_id,
                        'kind' => 'lecture',
                        'created_by' => auth()->id(),
                    ]);
                    $roomBusy[$pairKey][$freeRoom] = true;
                    if ($course->doctor_id) { $doctorBusy[$course->doctor_id][$pairKey] = true; }
                    $used[$pairKey] = true;
                    $made++;
                    $placed = true;
                    break;
                }
                if (! $placed) { $unplaced[] = $course->name_ar; }
                $j++;
            }
        }

        $msg = 'تم توليد ' . $made . ' موعدًا.';
        if ($unplaced) {
            $msg .= ' لم يجد مكانًا: ' . implode('، ', array_slice($unplaced, 0, 5)) . (count($unplaced) > 5 ? ' وآخرون' : '');
        }

        return back()->with('ok', $msg);
    }

    /** Student: only their own registered courses. */
    public function student(Request $request)
    {
        $student = $request->user();
        $courseIds = Enrollment::where('student_id', $student->id)
            ->where('status', 'enrolled')->pluck('course_id');

        return view('timetable.week', [
            'title' => 'جدولي الدراسي',
            'subtitle' => 'محاضرات المقررات المسجّلة فقط.',
            'entries' => $this->entries(CourseSchedule::whereIn('course_id', $courseIds)),
            'showDoctor' => true,
        ]);
    }

    /** Doctor: their own lectures. */
    public function doctor(Request $request)
    {
        $doctor = $request->user();

        return view('timetable.week', [
            'title' => 'جدول محاضراتي',
            'subtitle' => 'المقررات المسندة إليك.',
            'entries' => $this->entries(CourseSchedule::where('doctor_id', $doctor->id)),
            'showDoctor' => false,
        ]);
    }

    private function entries($query)
    {
        return $query->with(['course', 'room', 'slot', 'doctor'])
            ->get()
            ->sortBy(fn ($s) => [$s->day, $s->slot->position ?? 0])
            ->groupBy('day');
    }
}
