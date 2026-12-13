<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Enrollment;
use App\Models\Sheet;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Rebuilds the student population with clean, varied names. Everything that
 * hangs off a student (enrollments, submissions, attendance rows) is removed
 * first so nothing dangles, then the students, their results and their
 * attendance are recreated. Courses, doctors and assistants are untouched.
 */
class StudentReseedSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        AttendanceRecord::query()->delete();
        AttendanceSession::query()->delete();
        Submission::query()->delete();
        Sheet::query()->delete();
        Enrollment::query()->delete();
        User::where('role', 'student')->delete();
        Application::query()->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $core = new DatabaseSeeder();
        $core->seedStudents();
        $core->seedPastEnrollments();
        $core->seedAttendanceAndSheets();
    }
}
