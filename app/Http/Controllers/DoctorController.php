<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Sheet;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DoctorController extends Controller
{
    /** Only the doctor who owns the course may manage it. */
    private function authorizeCourse(Course $course, User $user, bool $allowAssistant = false): void
    {
        $ok = $course->doctor_id === $user->id
            || ($allowAssistant && $course->assistant_id === $user->id);
        abort_unless($ok, 403, 'هذا المقرر غير مسند إليك.');
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();
        $courses = $user->ownedCourses()->with('department')->withCount([
            'enrollments as students_count' => fn ($q) => $q->where('status', 'enrolled'),
        ])->get();

        return view('doctor.dashboard', [
            'courses' => $courses,
            'submissions' => Submission::whereIn('sheet_id', Sheet::whereIn('course_id', $courses->pluck('id'))->pluck('id'))
                ->where('status', 'submitted')->count(),
            'sheets' => Sheet::whereIn('course_id', $courses->pluck('id'))->count(),
            'students' => Enrollment::whereIn('course_id', $courses->pluck('id'))->where('status', 'enrolled')->distinct('student_id')->count('student_id'),
        ]);
    }

    public function courses(Request $request)
    {
        $courses = $request->user()->ownedCourses()->with('department')->withCount([
            'enrollments as students_count' => fn ($q) => $q->where('status', 'enrolled'),
        ])->orderBy('year_level')->get();

        return view('doctor.courses', ['courses' => $courses]);
    }

    public function course(Request $request, Course $course)
    {
        $this->authorizeCourse($course, $request->user(), true);
        $course->load(['department', 'doctor', 'assistant', 'prerequisites']);

        $students = User::whereIn('id', Enrollment::where('course_id', $course->id)->where('status', 'enrolled')->pluck('student_id'))
            ->orderBy('name')->get();

        $sheets = $course->sheets()->withCount('submissions')->orderByDesc('id')->get();
        $sessions = $course->sessions()->withCount([
            'records as present_count' => fn ($q) => $q->where('status', 'present'),
        ])->orderByDesc('session_date')->get();

        return view('doctor.course', [
            'course' => $course,
            'students' => $students,
            'sheets' => $sheets,
            'sessions' => $sessions,
            'canManage' => $course->doctor_id === $request->user()->id,
        ]);
    }

    /** A doctor adds a student only to his own course, and only an institute student. */
    public function addStudent(Request $request, Course $course)
    {
        $this->authorizeCourse($course, $request->user());
        $data = $request->validate([
            'student' => ['required', 'string'],
        ], ['student.required' => 'اكتب رقم الطالب أو اسم المستخدم.']);

        $needle = trim($data['student']);
        $student = User::where('role', 'student')
            ->where(fn ($q) => $q->where('student_id', $needle)->orWhere('username', $needle))
            ->first();

        if (! $student) {
            return back()->withErrors(['student' => 'لا يوجد طالب بهذا الرقم في المعهد.']);
        }

        if (Enrollment::where('student_id', $student->id)->where('course_id', $course->id)->where('status', 'enrolled')->exists()) {
            return back()->withErrors(['student' => 'الطالب مسجّل في هذا المقرر بالفعل.']);
        }

        Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'academic_year' => config('chi.academic_year'),
            'semester' => 'first',
            'status' => 'enrolled',
            'registered_at' => now(),
        ]);

        return back()->with('ok', 'تم إضافة ' . $student->name . ' (' . $student->student_id . ') إلى ' . $course->name_ar . '.');
    }

    public function removeStudent(Request $request, Course $course, User $student)
    {
        $this->authorizeCourse($course, $request->user());
        Enrollment::where('student_id', $student->id)->where('course_id', $course->id)->delete();

        return back()->with('ok', 'تم إزالة الطالب من المقرر.');
    }

    public function uploadSheet(Request $request, Course $course)
    {
        $this->authorizeCourse($course, $request->user());
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'due_at' => ['nullable', 'date'],
            'max_score' => ['nullable', 'integer', 'min:1', 'max:100'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:15360'],
        ], [
            'title.required' => 'اكتب عنوان الشيت.',
            'file.required' => 'اختر ملف الشيت بصيغة PDF.',
            'file.mimes' => 'ملف الشيت يجب أن يكون PDF.',
            'file.max' => 'حجم الملف يجب ألا يتجاوز 15 ميجابايت.',
        ]);

        $file = $request->file('file');
        // read size and name before moving: after move() the temp file is gone
        $originalName = $file->getClientOriginalName();
        $size = $file->getSize();
        $stored = 'sheets/' . $course->id . '-' . time() . '.pdf';
        $file->move(public_path('uploads/sheets'), basename($stored));

        Sheet::create([
            'course_id' => $course->id,
            'created_by' => $request->user()->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'file_path' => 'uploads/' . $stored,
            'file_name' => $originalName,
            'file_size' => $size,
            'max_score' => $data['max_score'] ?? 10,
            'due_at' => $data['due_at'] ?? null,
            'is_published' => true,
        ]);

        return back()->with('ok', 'تم رفع الشيت وأصبح ظاهرًا للطلاب.');
    }

    public function deleteSheet(Request $request, Sheet $sheet)
    {
        $this->authorizeCourse($sheet->course, $request->user());
        $path = public_path($sheet->file_path);
        if (is_file($path)) {
            @unlink($path);
        }
        $sheet->delete();

        return back()->with('ok', 'تم حذف الشيت.');
    }

    public function sheetSubmissions(Request $request, Sheet $sheet)
    {
        $this->authorizeCourse($sheet->course, $request->user(), true);

        return view('doctor.submissions', [
            'sheet' => $sheet->load('course'),
            'submissions' => $sheet->submissions()->with('student')->orderByDesc('submitted_at')->get(),
        ]);
    }

    public function gradeSubmission(Request $request, Submission $submission)
    {
        $this->authorizeCourse($submission->sheet->course, $request->user(), true);
        $data = $request->validate([
            'score' => ['required', 'numeric', 'min:0', 'max:' . $submission->sheet->max_score],
            'feedback' => ['nullable', 'string', 'max:1000'],
        ], [
            'score.required' => 'اكتب الدرجة.',
            'score.max' => 'الدرجة أكبر من درجة الشيت.',
        ]);

        $submission->update([
            'score' => $data['score'],
            'feedback' => $data['feedback'] ?? null,
            'status' => 'graded',
        ]);

        return back()->with('ok', 'تم تسجيل الدرجة.');
    }

    public function createSession(Request $request, Course $course)
    {
        $this->authorizeCourse($course, $request->user(), true);
        $data = $request->validate([
            'session_date' => ['required', 'date'],
            'title' => ['nullable', 'string', 'max:160'],
        ], ['session_date.required' => 'اختر تاريخ المحاضرة.']);

        $session = AttendanceSession::firstOrCreate(
            ['course_id' => $course->id, 'session_date' => $data['session_date']],
            ['created_by' => $request->user()->id, 'title' => $data['title'] ?? 'محاضرة']
        );

        $students = Enrollment::where('course_id', $course->id)->where('status', 'enrolled')->pluck('student_id');
        foreach ($students as $sid) {
            AttendanceRecord::firstOrCreate(
                ['attendance_session_id' => $session->id, 'student_id' => $sid],
                ['status' => 'present']
            );
        }

        return redirect()->route('staff.attendance.session', $session->id)
            ->with('ok', 'تم إنشاء المحاضرة، عدّل الحضور ثم احفظ.');
    }

    public function session(Request $request, AttendanceSession $session)
    {
        $this->authorizeCourse($session->course, $request->user(), true);
        $records = AttendanceRecord::with('student')->where('attendance_session_id', $session->id)->get();

        return view('doctor.attendance', [
            'session' => $session->load('course'),
            'records' => $records,
        ]);
    }

    public function saveSession(Request $request, AttendanceSession $session)
    {
        $this->authorizeCourse($session->course, $request->user(), true);
        $statuses = $request->input('status', []);
        foreach ($statuses as $recordId => $status) {
            if (in_array($status, ['present', 'absent', 'late', 'excused'], true)) {
                AttendanceRecord::where('id', $recordId)
                    ->where('attendance_session_id', $session->id)
                    ->update(['status' => $status]);
            }
        }

        return back()->with('ok', 'تم حفظ الحضور.');
    }
}
