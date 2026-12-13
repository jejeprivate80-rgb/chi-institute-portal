<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\InstallController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TimetableController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! Auth::check()) {
        return redirect()->route('login');
    }
    $user = Auth::user();

    return redirect(match ($user->role) {
        'admin' => route('admin.dashboard'),
        'doctor' => route('doctor.dashboard'),
        'assistant' => route('assistant.dashboard'),
        default => route('student.dashboard'),
    });
});

// ---- public: sign in, new student nomination card, password setup ----
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/setup/{token}', [AuthController::class, 'showSetup'])->name('setup.show');
Route::post('/setup/{token}', [AuthController::class, 'storeSetup'])->name('setup.store');

Route::get('/apply', [AdmissionController::class, 'form'])->name('apply');
Route::post('/apply', [AdmissionController::class, 'submit'])->name('apply.submit');
Route::get('/apply/status/{card?}', [AdmissionController::class, 'status'])->name('apply.status');

// ---- web installer for shared hosting (no SSH needed) ----
Route::get('/install', [InstallController::class, 'index'])->name('install');
Route::post('/install/run', [InstallController::class, 'run'])->name('install.run');

// ---- signed in ----
Route::middleware(['auth', 'password.set'])->group(function () {

    // shared staff pages
    Route::middleware('role:doctor,assistant')->group(function () {
        Route::get('/staff/attendance/{session}', [DoctorController::class, 'session'])->name('staff.attendance.session');
        Route::post('/staff/attendance/{session}', [DoctorController::class, 'saveSession'])->name('staff.attendance.save');
        Route::get('/staff/sheet/{sheet}/submissions', [DoctorController::class, 'sheetSubmissions'])->name('staff.sheet.submissions');
        Route::post('/staff/submission/{submission}/grade', [DoctorController::class, 'gradeSubmission'])->name('staff.submission.grade');
    });

    // ---- student ----
    Route::middleware('role:student')->prefix('student')->name('student.')->group(function () {
        Route::get('/', [StudentController::class, 'dashboard'])->name('dashboard');
        Route::get('/courses', [StudentController::class, 'courses'])->name('courses');
        Route::post('/courses/{course}/register', [StudentController::class, 'register'])->name('register');
        Route::delete('/courses/{course}/drop', [StudentController::class, 'drop'])->name('drop');
        Route::get('/course/{course}', [StudentController::class, 'course'])->name('course');
        Route::post('/sheet/{sheet}/submit', [StudentController::class, 'submitSheet'])->name('sheet.submit');
        Route::get('/attendance', [StudentController::class, 'attendance'])->name('attendance');
        Route::get('/transcript', [StudentController::class, 'transcript'])->name('transcript');
        Route::get('/timetable', [TimetableController::class, 'student'])->name('timetable');
    });

    // ---- doctor ----
    Route::middleware('role:doctor')->prefix('doctor')->name('doctor.')->group(function () {
        Route::get('/', [DoctorController::class, 'dashboard'])->name('dashboard');
        Route::get('/courses', [DoctorController::class, 'courses'])->name('courses');
        Route::get('/schedule', [TimetableController::class, 'doctor'])->name('schedule');
        Route::get('/course/{course}', [DoctorController::class, 'course'])->name('course');
        Route::post('/course/{course}/students', [DoctorController::class, 'addStudent'])->name('course.students.add');
        Route::delete('/course/{course}/students/{student}', [DoctorController::class, 'removeStudent'])->name('course.students.remove');
        Route::post('/course/{course}/sheets', [DoctorController::class, 'uploadSheet'])->name('course.sheets.upload');
        Route::delete('/sheet/{sheet}', [DoctorController::class, 'deleteSheet'])->name('sheet.delete');
        Route::post('/course/{course}/sessions', [DoctorController::class, 'createSession'])->name('course.sessions.create');
    });

    // ---- teaching assistant ----
    Route::middleware('role:assistant')->prefix('assistant')->name('assistant.')->group(function () {
        Route::get('/', [AssistantController::class, 'dashboard'])->name('dashboard');
        Route::get('/courses', [AssistantController::class, 'courses'])->name('courses');
        Route::get('/course/{course}', [AssistantController::class, 'course'])->name('course');
        Route::post('/course/{course}/sessions', [DoctorController::class, 'createSession'])->name('course.sessions.create');
    });

    // ---- admin ----
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/applications', [AdminController::class, 'applications'])->name('applications');
        Route::post('/applications/{application}/approve', [AdminController::class, 'approve'])->name('applications.approve');
        Route::post('/applications/{application}/reject', [AdminController::class, 'reject'])->name('applications.reject');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::post('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUser'])->name('users.toggle');
        Route::post('/users/{user}/reset', [AdminController::class, 'resetPassword'])->name('users.reset');
        Route::get('/timetable', [TimetableController::class, 'admin'])->name('timetable');
        Route::post('/timetable/generate', [TimetableController::class, 'generate'])->name('timetable.generate');
        Route::post('/timetable/{course}', [TimetableController::class, 'save'])->name('timetable.save');
        Route::delete('/timetable/{course}', [TimetableController::class, 'clear'])->name('timetable.clear');
        Route::get('/courses', [AdminController::class, 'courses'])->name('courses');
        Route::post('/courses/{course}/assign', [AdminController::class, 'assignCourse'])->name('courses.assign');
    });
});
