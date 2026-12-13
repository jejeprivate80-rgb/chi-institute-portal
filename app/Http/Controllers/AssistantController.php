<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Sheet;
use Illuminate\Http\Request;

class AssistantController extends Controller
{
    public function dashboard(Request $request)
    {
        $courses = $request->user()->assistedCourses()->with('department')->withCount([
            'enrollments as students_count' => fn ($q) => $q->where('status', 'enrolled'),
        ])->get();

        return view('assistant.dashboard', ['courses' => $courses]);
    }

    public function courses(Request $request)
    {
        return view('assistant.courses', ['courses' => $request->user()->assistedCourses()->with('department')->get()]);
    }

    public function course(Request $request, Course $course)
    {
        abort_unless($course->assistant_id === $request->user()->id, 403, 'هذا المقرر غير مسند إليك.');
        $students = \App\Models\User::whereIn('id', Enrollment::where('course_id', $course->id)
            ->where('status', 'enrolled')->pluck('student_id'))->orderBy('name')->get();

        return view('assistant.course', [
            'course' => $course->load(['department', 'doctor', 'prerequisites']),
            'students' => $students,
            'sheets' => $course->sheets()->withCount('submissions')->get(),
            'sessions' => $course->sessions()->orderByDesc('session_date')->get(),
        ]);
    }
}
