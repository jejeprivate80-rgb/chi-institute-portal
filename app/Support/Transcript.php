<?php

namespace App\Support;

use App\Models\Enrollment;
use Illuminate\Support\Collection;

class Transcript
{
    /** @var Collection<int, Enrollment> */
    private Collection $rows;

    public function __construct(Collection $enrollments)
    {
        $this->rows = $enrollments;
    }

    public static function forStudent(int $studentId): self
    {
        return new self(
            Enrollment::with('course.department')
                ->where('student_id', $studentId)
                ->whereIn('status', ['passed', 'failed', 'enrolled'])
                ->get()
        );
    }

    /** Every enrollment row, whatever its status. */
    public function all(): Collection
    {
        return $this->rows;
    }

    public function completed(): Collection
    {
        return $this->rows->whereIn('status', ['passed', 'failed'])->sortBy('academic_year')->values();
    }

    public function current(): Collection
    {
        return $this->rows->where('status', 'enrolled')->values();
    }

    public function gpa(): float
    {
        $graded = $this->completed()->filter(fn ($e) => $e->grade_points !== null);
        $credits = $graded->sum(fn ($e) => $e->course->credits ?? 0);
        if ($credits <= 0) {
            return 0.0;
        }
        $points = $graded->sum(fn ($e) => ($e->grade_points ?? 0) * ($e->course->credits ?? 0));

        return round($points / $credits, 2);
    }

    public function earnedCredits(): int
    {
        return (int) $this->completed()->where('status', 'passed')->sum(fn ($e) => $e->course->credits ?? 0);
    }

    public function currentCredits(): int
    {
        return (int) $this->current()->sum(fn ($e) => $e->course->credits ?? 0);
    }

    public function passedCourseIds(): array
    {
        return $this->rows->where('status', 'passed')->pluck('course_id')->all();
    }

    public function failedCourseIds(): array
    {
        return $this->rows->where('status', 'failed')->pluck('course_id')->all();
    }

    public function attemptedCourseIds(): array
    {
        return $this->rows->pluck('course_id')->unique()->all();
    }

    public function byYear(): Collection
    {
        return $this->completed()->groupBy(fn ($e) => $e->course->year_level ?? 0);
    }
}
