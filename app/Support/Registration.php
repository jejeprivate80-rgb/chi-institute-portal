<?php

namespace App\Support;

use App\Models\Course;
use App\Models\CourseSchedule;
use App\Models\Enrollment;
use App\Models\User;

/**
 * Course registration rules:
 *  - a maximum of 16 credit hours in the current semester
 *  - prerequisites must be passed before the course can be taken
 *  - a passed course can never be taken again
 */
class Registration
{
    public function __construct(private User $student)
    {
    }

    public function transcript(): Transcript
    {
        return Transcript::forStudent($this->student->id);
    }

    public function currentCredits(?string $semester = null): int
    {
        $query = Enrollment::where('student_id', $this->student->id)
            ->where('academic_year', config('chi.academic_year'))
            ->where('status', 'enrolled');
        if ($semester !== null) {
            $query->where('semester', $semester);
        }

        return (int) $query->with('course')->get()->sum(fn ($e) => $e->course->credits ?? 0);
    }

    public function remainingCredits(?string $semester = null): int
    {
        return max(0, (int) config('chi.max_credit_hours') - $this->currentCredits($semester));
    }

    /** Why the student may not register this course, or null when they may. */
    public function blockReason(Course $course, string $semester = 'first'): ?string
    {
        $t = $this->transcript();

        if (in_array($course->id, $t->passedCourseIds(), true)) {
            return 'هذا المقرر تم اجتيازه بالفعل ولا يمكن إعادة دراسته.';
        }

        $already = Enrollment::where('student_id', $this->student->id)
            ->where('course_id', $course->id)
            ->where('academic_year', config('chi.academic_year'))
            ->where('semester', $semester)
            ->whereIn('status', ['enrolled'])
            ->exists();
        if ($already) {
            return 'أنت مسجّل في هذا المقرر بالفعل.';
        }

        $failed = $t->failedCourseIds();
        foreach ($course->prerequisites as $prereq) {
            if (! in_array($prereq->id, $t->passedCourseIds(), true)) {
                $reason = in_array($prereq->id, $failed, true)
                    ? 'لقد رسبت في ' . $prereq->name_ar . '، ولا يمكن تسجيل ' . $course->name_ar . ' قبل اجتيازه.'
                    : 'المتطلب السابق ' . $prereq->name_ar . ' غير مجتاز بعد.';
                return $reason;
            }
        }

        if ($course->credits > $this->remainingCredits($semester)) {
            return 'تسجيل هذا المقرر يتجاوز الحد الأقصى ' . config('chi.max_credit_hours') . ' ساعة معتمدة.';
        }

        // timetable clash with a course the student already holds this semester
        $mine = Enrollment::where('student_id', $this->student->id)
            ->where('status', 'enrolled')->where('semester', $semester)->pluck('course_id');
        $mySlots = CourseSchedule::with('course')
            ->whereIn('course_id', $mine)->get();
        foreach (CourseSchedule::where('course_id', $course->id)->get() as $slot) {
            foreach ($mySlots as $mineSlot) {
                if ($mineSlot->day === $slot->day && $mineSlot->time_slot_id === $slot->time_slot_id) {
                    return 'يتعارض هذا المقرر مع ' . ($mineSlot->course->name_ar ?? 'مقرر آخر')
                        . ' في نفس اليوم والوقت (' . CourseSchedule::dayName((int) $slot->day) . ').';
                }
            }
        }

        return null;
    }

    /** Courses the student can see and register for this year. */
    public function availableCourses(string $semester = 'first')
    {
        $courses = Course::with(['department', 'prerequisites', 'doctor'])
            ->where('department_id', $this->student->department_id)
            ->where('year_level', $this->student->year_level)
            ->whereIn('semester', [$semester, 'both'])
            ->orderBy('code')
            ->get();

        return $courses->map(function (Course $course) use ($semester) {
            $reason = $this->blockReason($course, $semester);

            return [
                'course' => $course,
                'blocked' => $reason,
                'registered' => Enrollment::where('student_id', $this->student->id)
                    ->where('course_id', $course->id)
                    ->where('academic_year', config('chi.academic_year'))
                    ->where('semester', $semester)
                    ->where('status', 'enrolled')->exists(),
            ];
        });
    }
}
