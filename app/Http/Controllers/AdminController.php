<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\AttendanceSession;
use App\Models\Course;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\Sheet;
use App\Models\User;
use App\Support\StudentId;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        return view('admin.dashboard', [
            'students' => User::where('role', 'student')->count(),
            'doctors' => User::where('role', 'doctor')->count(),
            'assistants' => User::where('role', 'assistant')->count(),
            'pending' => Application::where('status', 'pending')->count(),
            'courses' => Course::count(),
            'departments' => Department::withCount(['courses'])->get(),
            'recent' => Application::where('status', 'pending')->latest()->take(6)->get(),
            'enrollments' => Enrollment::where('academic_year', config('chi.academic_year'))->where('status', 'enrolled')->count(),
            'sheets' => Sheet::count(),
            'sessions' => AttendanceSession::count(),
        ]);
    }

    // ---------------- applications (nomination cards) ----------------

    public function applications(Request $request)
    {
        $status = $request->query('status', 'pending');
        $query = Application::with('department')->latest();
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        return view('admin.applications', [
            'applications' => $query->paginate(20)->withQueryString(),
            'status' => $status,
            'counts' => [
                'pending' => Application::where('status', 'pending')->count(),
                'approved' => Application::where('status', 'approved')->count(),
                'rejected' => Application::where('status', 'rejected')->count(),
            ],
        ]);
    }

    public function approve(Request $request, Application $application)
    {
        if ($application->status === 'approved') {
            return back()->withErrors(['application' => 'هذا الطلب تم اعتماده بالفعل.']);
        }

        $department = $application->department ?? Department::first();
        $yearLevel = 1;

        $created = DB::transaction(function () use ($application, $department, $yearLevel, $request) {
            $serial = User::where('role', 'student')
                ->where('department_id', $department->id)
                ->where('year_level', $yearLevel)->count() + 1;

            do {
                $studentId = StudentId::make($department->code, $yearLevel, $serial);
                $serial++;
            } while (User::where('student_id', $studentId)->exists());

            $group = $this->nextGroup($department, $yearLevel);

            $user = User::create([
                'name' => $application->full_name,
                'username' => StudentId::username($studentId),
                'email' => $application->email,
                'password' => Hash::make(Str::random(32)),
                'role' => 'student',
                'phone' => $application->phone,
                'national_id' => $application->national_id,
                'department_id' => $department->id,
                'year_level' => $yearLevel,
                'group_code' => $group,
                'student_id' => $studentId,
                'is_active' => true,
                'must_set_password' => true,
                'setup_token' => Str::random(48),
                'setup_token_expires_at' => now()->addDays(30),
            ]);

            $application->update([
                'status' => 'approved',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'user_id' => $user->id,
                'generated_username' => $user->username,
                'generated_student_id' => $studentId,
            ]);

            return $user;
        });

        return back()->with('ok', 'تم اعتماد الطلب. اسم المستخدم: ' . $created->username . ' — رقم الطالب: ' . $created->student_id);
    }

    public function reject(Request $request, Application $application)
    {
        $data = $request->validate(['admin_note' => ['nullable', 'string', 'max:255']]);
        $application->update([
            'status' => 'rejected',
            'admin_note' => $data['admin_note'] ?? 'بيانات غير مكتملة.',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('ok', 'تم رفض الطلب.');
    }

    private function nextGroup(Department $department, int $yearLevel): string
    {
        $prefix = $department->code . '-' . $yearLevel . '-';
        $counts = User::where('role', 'student')
            ->where('department_id', $department->id)
            ->where('year_level', $yearLevel)
            ->where('group_code', 'like', $prefix . '%')
            ->select('group_code', DB::raw('count(*) as c'))
            ->groupBy('group_code')->pluck('c', 'group_code');

        foreach ($counts as $group => $c) {
            if ($c < 5) {
                return $group;
            }
        }

        return $prefix . str_pad((string) (count($counts) + 1), 2, '0', STR_PAD_LEFT);
    }

    // ---------------- accounts ----------------

    public function users(Request $request)
    {
        $role = $request->query('role', 'student');
        $search = trim((string) $request->query('q', ''));

        $query = User::with('department')->orderBy('name');
        if ($role !== 'all') {
            $query->where('role', $role);
        }
        if ($search !== '') {
            $query->where(fn ($q) => $q->where('name', 'like', "%$search%")
                ->orWhere('username', 'like', "%$search%")
                ->orWhere('student_id', 'like', "%$search%")
                ->orWhere('phone', 'like', "%$search%"));
        }

        return view('admin.users', [
            'users' => $query->paginate(25)->withQueryString(),
            'role' => $role,
            'search' => $search,
            'counts' => [
                'student' => User::where('role', 'student')->count(),
                'doctor' => User::where('role', 'doctor')->count(),
                'assistant' => User::where('role', 'assistant')->count(),
                'admin' => User::where('role', 'admin')->count(),
            ],
        ]);
    }

    public function createUser()
    {
        return view('admin.user-form', [
            'departments' => Department::orderBy('id')->get(),
            'user' => new User(),
        ]);
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'role' => ['required', 'in:student,doctor,assistant,admin'],
            'username' => ['required', 'string', 'max:40', 'unique:users,username', 'alpha_dash'],
            'email' => ['nullable', 'email', 'max:160', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'year_level' => ['nullable', 'integer', 'min:1', 'max:5'],
            'job_title' => ['nullable', 'string', 'max:120'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'name.required' => 'اكتب الاسم.',
            'username.required' => 'اكتب اسم المستخدم.',
            'username.unique' => 'اسم المستخدم مستخدم بالفعل.',
            'username.alpha_dash' => 'اسم المستخدم بحروف وأرقام فقط.',
            'password.min' => 'كلمة المرور لا تقل عن 8 أحرف.',
        ]);

        $studentId = null;
        $group = null;
        if ($data['role'] === 'student') {
            $department = Department::findOrFail($data['department_id']);
            $year = (int) ($data['year_level'] ?? 1);
            $serial = User::where('role', 'student')->where('department_id', $department->id)->where('year_level', $year)->count() + 1;
            do {
                $studentId = StudentId::make($department->code, $year, $serial);
                $serial++;
            } while (User::where('student_id', $studentId)->exists());
            $group = $this->nextGroup($department, $year);
        }

        User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'] ?? null,
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'phone' => $data['phone'] ?? null,
            'department_id' => $data['department_id'] ?? null,
            'year_level' => $data['role'] === 'student' ? (int) ($data['year_level'] ?? 1) : null,
            'group_code' => $group,
            'student_id' => $studentId,
            'job_title' => $data['job_title'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('admin.users', ['role' => $data['role']])
            ->with('ok', 'تم إنشاء الحساب' . ($studentId ? ' برقم طالب ' . $studentId : '') . '.');
    }

    public function editUser(User $user)
    {
        return view('admin.user-form', [
            'departments' => Department::orderBy('id')->get(),
            'user' => $user,
        ]);
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:30'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'year_level' => ['nullable', 'integer', 'min:1', 'max:5'],
            'job_title' => ['nullable', 'string', 'max:120'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return back()->with('ok', 'تم تحديث بيانات الحساب.');
    }

    public function toggleUser(User $user)
    {
        abort_if($user->id === auth()->id(), 403, 'لا يمكنك إيقاف حسابك.');
        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('ok', $user->is_active ? 'تم تنشيط الحساب.' : 'تم إيقاف الحساب.');
    }

    public function resetPassword(User $user)
    {
        $token = Str::random(48);
        $user->update([
            'setup_token' => $token,
            'setup_token_expires_at' => now()->addDays(30),
            'must_set_password' => true,
        ]);

        return back()->with('ok', 'رابط تعيين كلمة المرور: ' . route('setup.show', $token));
    }

    // ---------------- courses ----------------

    public function courses(Request $request)
    {
        $department = $request->query('department');
        $query = Course::with(['department', 'doctor', 'assistant'])->orderBy('department_id')->orderBy('year_level')->orderBy('code');
        if ($department) {
            $query->whereHas('department', fn ($q) => $q->where('code', $department));
        }

        return view('admin.courses', [
            'courses' => $query->get(),
            'departments' => Department::orderBy('id')->get(),
            'selected' => $department,
            'doctors' => User::whereIn('role', ['doctor', 'assistant'])->orderBy('name')->get(),
        ]);
    }

    public function assignCourse(Request $request, Course $course)
    {
        $data = $request->validate([
            'doctor_id' => ['nullable', 'exists:users,id'],
            'assistant_id' => ['nullable', 'exists:users,id'],
        ]);
        $course->update($data);

        return back()->with('ok', 'تم تحديث إسناد المقرر.');
    }
}
