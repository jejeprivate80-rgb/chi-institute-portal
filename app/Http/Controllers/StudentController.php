<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Sheet;
use App\Models\Submission;
use App\Support\Registration;
use App\Support\Transcript;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    public function dashboard(Request $request)
    {
        $student = $request->user();
        $registration = new Registration($student);
        $transcript = $registration->transcript();

        $enrollments = Enrollment::with(['course.doctor', 'course.department'])
            ->where('student_id', $student->id)
            ->where('academic_year', config('chi.academic_year'))
            ->where('status', 'enrolled')
            ->get();

        $courseIds = $enrollments->pluck('course_id');
        $sheets = Sheet::with('course')
            ->whereIn('course_id', $courseIds)
            ->where('is_published', true)
            ->latest()
            ->take(5)->get();

        $attendance = AttendanceRecord::where('student_id', $student->id)->get();
        $attendanceRate = $attendance->count()
            ? round($attendance->where('status', '!=', 'absent')->count() / $attendance->count() * 100)
            : 100;

        return view('student.dashboard', [
            'enrollments' => $enrollments,
            'credits' => $enrollments->sum(fn ($e) => $e->course->credits),
            'maxCredits' => config('chi.max_credit_hours'),
            'gpa' => $transcript->gpa(),
            'earned' => $transcript->earnedCredits(),
            'sheets' => $sheets,
            'attendanceRate' => $attendanceRate,
            'submittedCount' => Submission::where('student_id', $student->id)->count(),
        ]);
    }

    public function courses(Request $request)
    {
        $student = $request->user();
        $registration = new Registration($student);
        $semester = $this->semesterFrom($request);

        $rows = $registration->availableCourses($semester);
        $enrollments = Enrollment::with('course')
            ->where('student_id', $student->id)
            ->where('academic_year', config('chi.academic_year'))
            ->where('status', 'enrolled')
            ->where('semester', $semester)
            ->get();

        return view('student.courses', [
            'rows' => $rows,
            'enrollments' => $enrollments,
            'credits' => $registration->currentCredits($semester),
            'maxCredits' => config('chi.max_credit_hours'),
            'semester' => $semester,
        ]);
    }

    private function semesterFrom(Request $request): string
    {
        $semester = (string) $request->input('semester', 'first');

        return in_array($semester, ['first', 'second'], true) ? $semester : 'first';
    }

    public function register(Request $request, Course $course)
    {
        $student = $request->user();
        $registration = new Registration($student);
        $semester = $this->semesterFrom($request);
        $reason = $registration->blockReason($course, $semester);
        if ($reason) {
            return back()->withErrors(['register' => $reason]);
        }

        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'academic_year' => config('chi.academic_year'),
            'semester' => $semester,
            'status' => 'enrolled',
            'registered_at' => now(),
        ]);

        return back()->with('ok', 'تم تسجيل ' . $course->name_ar . ' بنجاح.');
    }

    public function drop(Request $request, Course $course)
    {
        Enrollment::where('student_id', $request->user()->id)
            ->where('course_id', $course->id)
            ->where('academic_year', config('chi.academic_year'))
            ->where('semester', $this->semesterFrom($request))
            ->where('status', 'enrolled')
            ->delete();

        return back()->with('ok', 'تم إلغاء تسجيل ' . $course->name_ar . '.');
    }

    public function course(Request $request, Course $course)
    {
        $student = $request->user();
        $enrolled = Enrollment::where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->whereIn('status', ['enrolled', 'passed', 'failed'])
            ->exists();

        $sheets = Sheet::with(['submissions' => fn ($q) => $q->where('student_id', $student->id)])
            ->where('course_id', $course->id)
            ->where('is_published', true)
            ->orderBy('id')
            ->get();

        $sessions = $course->sessions()->orderByDesc('session_date')->get();
        $records = AttendanceRecord::where('student_id', $student->id)
            ->whereIn('attendance_session_id', $sessions->pluck('id'))
            ->get()->keyBy('attendance_session_id');

        return view('student.course', [
            'course' => $course->load(['doctor', 'assistant', 'department', 'prerequisites']),
            'enrolled' => $enrolled,
            'sheets' => $sheets,
            'sessions' => $sessions,
            'records' => $records,
        ]);
    }

    public function submitSheet(Request $request, Sheet $sheet)
    {
        $student = $request->user();
        $request->validate([
            'file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ], [
            'file.required' => 'اختر ملف الحل بصيغة PDF.',
            'file.mimes' => 'الملف يجب أن يكون PDF.',
            'file.max' => 'حجم الملف يجب ألا يتجاوز 10 ميجابايت.',
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $size = $file->getSize();
        $name = 'submissions/' . $sheet->id . '-' . $student->id . '-' . time() . '.pdf';
        $file->move(public_path('uploads/submissions'), basename($name));

        Submission::updateOrCreate(
            ['sheet_id' => $sheet->id, 'student_id' => $student->id],
            [
                'file_path' => 'uploads/' . $name,
                'file_name' => $originalName,
                'file_size' => $size,
                'submitted_at' => now(),
                'status' => 'submitted',
                'score' => null,
                'feedback' => null,
            ]
        );

        return back()->with('ok', 'تم رفع الحل. سيظهر لك تصحيح الدكتور هنا.');
    }

    public function attendance(Request $request)
    {
        $student = $request->user();
        $records = AttendanceRecord::with(['session.course'])
            ->where('student_id', $student->id)
            ->get()
            ->sortByDesc(fn ($r) => $r->session->session_date);

        $byCourse = $records->groupBy(fn ($r) => $r->session->course->name_ar);

        return view('student.attendance', [
            'records' => $records,
            'byCourse' => $byCourse,
            'total' => $records->count(),
            'present' => $records->where('status', 'present')->count(),
            'absent' => $records->where('status', 'absent')->count(),
            'late' => $records->where('status', 'late')->count(),
        ]);
    }

    public function transcript(Request $request)
    {
        $student = $request->user()->load('department');
        $transcript = Transcript::forStudent($student->id);

        $maxYear = (int) ($student->department->years ?? 4);
        $semesters = ['first' => 'الفصل الأول', 'second' => 'الفصل الثاني'];

        // default: the student's current year and the semester they are enrolled in now
        $defaultSemester = $transcript->current()->first()->semester ?? 'first';
        if (! array_key_exists($defaultSemester, $semesters)) {
            $defaultSemester = 'first';
        }

        $year = (int) $request->query('year', $student->year_level ?: 1);
        $year = max(1, min($maxYear, $year ?: 1));

        $semester = (string) $request->query('semester', $defaultSemester);
        if (! array_key_exists($semester, $semesters)) {
            $semester = $defaultSemester;
        }

        $rows = $transcript->all()
            ->filter(fn ($e) => (int) ($e->course->year_level ?? 0) === $year && $e->semester === $semester)
            ->sortBy(fn ($e) => $e->course->code)
            ->values();

        $graded = $rows->filter(fn ($e) => $e->grade_points !== null);
        $selCredits = (int) $graded->sum(fn ($e) => $e->course->credits ?? 0);
        $selPoints = $graded->sum(fn ($e) => ($e->grade_points ?? 0) * ($e->course->credits ?? 0));

        return view('student.transcript', [
            'student' => $student,
            'transcript' => $transcript,
            'rows' => $rows,
            'year' => $year,
            'semester' => $semester,
            'semesters' => $semesters,
            'maxYear' => $maxYear,
            'selectedGpa' => $selCredits > 0 ? round($selPoints / $selCredits, 2) : null,
            'selectedCredits' => (int) $rows->where('status', 'passed')->sum(fn ($e) => $e->course->credits ?? 0),
        ]);
    }
}
