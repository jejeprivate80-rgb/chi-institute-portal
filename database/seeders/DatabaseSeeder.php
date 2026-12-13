<?php

namespace Database\Seeders;

use App\Models\AttendanceRecord;
use App\Models\AttendanceSession;
use App\Models\Course;
use App\Models\Department;
use App\Models\Enrollment;
use App\Models\Setting;
use App\Models\Sheet;
use App\Models\Submission;
use App\Models\User;
use App\Support\PdfDoc;
use App\Support\StudentId;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /** Target number of seeded students. */
    public const STUDENTS = 1000;

    public function run(): void
    {
        $this->call(CoreSeeder::class);
        $this->seedStudents();
        $this->seedPastEnrollments();
        $this->seedAttendanceAndSheets();
    }

    public function seedStudents(): void
    {
        $departments = Department::all()->keyBy('code');
        $demo = env('DEMO_PASSWORD');
        if (! $demo) {
            throw new RuntimeException('Set DEMO_PASSWORD in the environment before seeding demo accounts.');
        }
        $password = Hash::make($demo);
        $now = now();
        $rows = [];
        $serial = [];   // "CS-1" => next serial

        // Spread the intake across departments and years, roughly in proportion
        // to how many years each department runs.
        $buckets = [];
        foreach ($departments as $code => $dept) {
            for ($year = 1; $year <= $dept->years; $year++) {
                $buckets[] = [$code, $year];
            }
        }

        $perBucket = (int) ceil(self::STUDENTS / count($buckets));
        $created = 0;

        foreach ($buckets as $i => [$code, $year]) {
            $count = ($i === count($buckets) - 1)
                ? max(0, self::STUDENTS - $created)
                : $perBucket;

            $dept = $departments[$code];
            $key = $code . '-' . $year;
            $serial[$key] = 1;

            for ($n = 0; $n < $count; $n++) {
                $serialNo = $serial[$key]++;
                $studentId = StudentId::make($code, $year, $serialNo);
                // Deterministic pairing that stays varied: the first name advances by a
                // stride coprime with its list, and the family name adds a carry from the
                // 60-block so a first name never repeats with the same family name.
                $firsts = count(CourseCatalog::FIRST_NAMES);
                $lasts  = count(CourseCatalog::LAST_NAMES);
                $k = $created; // unique per student across the whole seed
                $first = CourseCatalog::FIRST_NAMES[($k * 13) % $firsts];
                $last  = CourseCatalog::LAST_NAMES[($k * 7 + intdiv($k, $firsts)) % $lasts];
                $group = (int) floor(($n) / 5) + 1;   // five students per group

                $rows[] = [
                    'name' => $first . ' ' . $last,
                    'username' => StudentId::username($studentId),
                    'email' => null,
                    'password' => $password,
                    'role' => 'student',
                    'phone' => '010' . str_pad((string) (10000000 + $created * 37 % 89999999), 8, '0', STR_PAD_LEFT),
                    'national_id' => '3' . str_pad((string) (1000000000000 + $created * 131), 13, '0', STR_PAD_LEFT),
                    'department_id' => $dept->id,
                    'year_level' => $year,
                    'group_code' => $code . '-' . $year . '-' . str_pad((string) $group, 2, '0', STR_PAD_LEFT),
                    'student_id' => $studentId,
                    'job_title' => null,
                    'office_ar' => null,
                    'is_active' => true,
                    'must_set_password' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                $created++;

                if (count($rows) >= 250) {
                    DB::table('users')->insert($rows);
                    $rows = [];
                }
            }
        }

        if ($rows) {
            DB::table('users')->insert($rows);
        }
    }

    /** Past years: passed/failed results so every student has a transcript and GPA. */
    public function seedPastEnrollments(): void
    {
        $courses = Course::with('department')->get()->groupBy(fn ($c) => $c->department->code . '-' . $c->year_level);
        $students = User::where('role', 'student')->get(['id', 'department_id', 'year_level']);
        $deptCodes = Department::pluck('code', 'id');

        $rows = [];
        $now = now();

        foreach ($students as $student) {
            $code = $deptCodes[$student->department_id] ?? 'CS';
            $currentYear = (int) config('student_id.base_year', 2026) - ($student->year_level - 1);

            // current year courses -> enrolled
            foreach ($courses[$code . '-' . $student->year_level] ?? [] as $course) {
                $rows[] = [
                    'student_id' => $student->id,
                    'course_id' => $course->id,
                    'academic_year' => config('chi.academic_year'),
                    'semester' => 'first',
                    'status' => 'enrolled',
                    'final_score' => null,
                    'grade' => null,
                    'grade_points' => null,
                    'registered_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            // previous years -> finished with a grade
            for ($year = 1; $year < $student->year_level; $year++) {
                $ay = ($currentYear - ($student->year_level - $year)) . '/' . ($currentYear - ($student->year_level - $year) + 1);
                foreach ($courses[$code . '-' . $year] ?? [] as $course) {
                    $score = 45 + (($student->id * 17 + $course->id * 29 + $year * 7) % 55);
                    $failed = $score < 50;
                    [$grade, $points] = self::gradeFor($score);
                    $rows[] = [
                        'student_id' => $student->id,
                        'course_id' => $course->id,
                        'academic_year' => $ay,
                        'semester' => 'first',
                        'status' => $failed ? 'failed' : 'passed',
                        'final_score' => $score,
                        'grade' => $grade,
                        'grade_points' => $points,
                        'registered_at' => $now,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }

            if (count($rows) >= 400) {
                DB::table('enrollments')->insert($rows);
                $rows = [];
            }
        }

        if ($rows) {
            DB::table('enrollments')->insert($rows);
        }
    }

    public static function gradeFor(float $score): array
    {
        return match (true) {
            $score >= 90 => ['A', 4.00],
            $score >= 85 => ['A-', 3.70],
            $score >= 80 => ['B+', 3.30],
            $score >= 75 => ['B', 3.00],
            $score >= 70 => ['B-', 2.70],
            $score >= 65 => ['C+', 2.30],
            $score >= 60 => ['C', 2.00],
            $score >= 55 => ['D+', 1.70],
            $score >= 50 => ['D', 1.00],
            default => ['F', 0.00],
        };
    }

    /** A little real activity: attendance sessions and sheets with submissions. */
    public function seedAttendanceAndSheets(): void
    {
        $courses = Course::orderBy('id')->get();
        $pdf = $this->samplePdf();
        $now = now();

        foreach ($courses as $i => $course) {
            $studentIds = Enrollment::where('course_id', $course->id)
                ->where('status', 'enrolled')->pluck('student_id')->take(12);
            if ($studentIds->isEmpty()) {
                continue;
            }

            if ($i % 2 === 0) {
                foreach ([7, 14, 21] as $daysAgo) {
                    $session = AttendanceSession::create([
                        'course_id' => $course->id,
                        'created_by' => $course->doctor_id ?? $course->assistant_id ?? 1,
                        'session_date' => $now->copy()->subDays($daysAgo)->toDateString(),
                        'title' => 'محاضرة',
                    ]);
                    foreach ($studentIds as $k => $sid) {
                        AttendanceRecord::create([
                            'attendance_session_id' => $session->id,
                            'student_id' => $sid,
                            'status' => (($sid + $daysAgo) % 7 === 0) ? 'absent' : (((($sid + $daysAgo) % 11) === 0) ? 'late' : 'present'),
                        ]);
                    }
                }
            }

            $sheet = Sheet::create([
                'course_id' => $course->id,
                'created_by' => $course->doctor_id ?? 1,
                'title' => 'شيت ' . ($i + 1) . ' - ' . $course->name_ar,
                'description' => 'حل الأسئلة المرفقة وتسليم الحل بصيغة PDF قبل نهاية الأسبوع.',
                'file_path' => $pdf['path'],
                'file_name' => $pdf['name'],
                'file_size' => $pdf['size'],
                'max_score' => 10,
                'due_at' => $now->copy()->addDays(7),
                'is_published' => true,
            ]);

            foreach ($studentIds->take(4) as $sid) {
                Submission::create([
                    'sheet_id' => $sheet->id,
                    'student_id' => $sid,
                    'file_path' => $pdf['path'],
                    'file_name' => $pdf['name'],
                    'file_size' => $pdf['size'],
                    'submitted_at' => $now->copy()->subDays(2),
                    'score' => 7 + ($sid % 4),
                    'status' => 'graded',
                    'feedback' => 'حل جيد، راجع السؤال الثالث.',
                ]);
            }
        }
    }

    /** One small valid PDF reused by the seeded sheets. */
    private function samplePdf(): array
    {
        $dir = public_path('uploads/sheets');
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $file = $dir . '/sample-sheet.pdf';
        if (! file_exists($file)) {
            file_put_contents($file, PdfDoc::simple('Cairo Higher Institute - Sample Sheet'));
        }

        return ['path' => 'uploads/sheets/sample-sheet.pdf', 'name' => 'sample-sheet.pdf', 'size' => filesize($file)];
    }
}
