<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Department;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CoreSeeder extends Seeder
{
    public function run(): void
    {
        // ---- departments ----
        $departments = [];
        foreach (CourseCatalog::DEPARTMENTS as $d) {
            $departments[$d['code']] = Department::updateOrCreate(['code' => $d['code']], $d);
        }

        $demo = env('DEMO_PASSWORD');
        if (! $demo) {
            throw new RuntimeException('Set DEMO_PASSWORD in the environment before seeding demo accounts.');
        }
        $password = Hash::make($demo);

        // ---- admins ----
        foreach (CourseCatalog::ADMINS as $i => [$ar, $en, $username, $title]) {
            User::updateOrCreate(['username' => $username], [
                'name' => $ar, 'email' => $username . '@chi.edu.eg', 'password' => $password,
                'role' => 'admin', 'job_title' => $title, 'is_active' => true,
            ]);
        }

        // ---- doctors (two per department) ----
        $doctors = [];
        foreach (CourseCatalog::DOCTORS as [$dept, $ar, $en, $username, $title, $courses]) {
            $doctors[$username] = User::updateOrCreate(['username' => $username], [
                'name' => $ar, 'email' => $username . '@chi.edu.eg', 'password' => $password,
                'role' => 'doctor', 'department_id' => $departments[$dept]->id,
                'job_title' => $title, 'office_ar' => 'مبنى ' . $dept . ' - الدور الثاني', 'is_active' => true,
            ]);
        }

        // ---- teaching assistants (two per department) ----
        $assistants = [];
        foreach (CourseCatalog::ASSISTANTS as [$dept, $ar, $en, $username, $courses]) {
            $assistants[$username] = User::updateOrCreate(['username' => $username], [
                'name' => $ar, 'email' => $username . '@chi.edu.eg', 'password' => $password,
                'role' => 'assistant', 'department_id' => $departments[$dept]->id,
                'job_title' => 'معيد', 'is_active' => true,
            ]);
        }

        // ---- courses ----
        $codes = [];
        foreach (CourseCatalog::COURSES as [$dept, $year, $code, $nameAr, $nameEn, $credits, $isProject, $prereq]) {
            $course = Course::updateOrCreate(['code' => $code], [
                'department_id' => $departments[$dept]->id,
                'year_level' => $year,
                'name_ar' => $nameAr,
                'name_en' => $nameEn,
                'credits' => $credits,
                'is_project' => $isProject,
                'semester' => 'first',
                'description_ar' => null,
            ]);
            $codes[$code] = $course;
        }

        // ---- prerequisites (Web I blocks Web II, etc.) ----
        foreach (CourseCatalog::COURSES as [$dept, $year, $code, $nameAr, $nameEn, $credits, $isProject, $prereq]) {
            if ($prereq && isset($codes[$prereq])) {
                $codes[$code]->prerequisites()->syncWithoutDetaching([$codes[$prereq]->id]);
            }
        }

        // ---- course ownership: doctors and assistants only ever own their own courses ----
        foreach (CourseCatalog::DOCTORS as [$dept, $ar, $en, $username, $title, $owned]) {
            $doctor = $doctors[$username];
            Course::whereIn('code', $owned)->update(['doctor_id' => $doctor->id]);
            // keep every course in that department covered by one of its two doctors
            $rest = Course::where('department_id', $departments[$dept]->id)
                ->whereNull('doctor_id')->pluck('id');
            foreach ($rest as $i => $id) {
                Course::whereKey($id)->update(['doctor_id' => $doctor->id]);
            }
        }

        foreach (CourseCatalog::ASSISTANTS as [$dept, $ar, $en, $username, $owned]) {
            $assistant = $assistants[$username];
            Course::whereIn('code', $owned)->update(['assistant_id' => $assistant->id]);
        }

        // any course still without an assistant gets one from its department
        foreach ($departments as $code => $dept) {
            $assistant = $assistants[array_values(array_filter(CourseCatalog::ASSISTANTS, fn ($a) => $a[0] === $code))[0][3]];
            Course::where('department_id', $dept->id)->whereNull('assistant_id')
                ->update(['assistant_id' => $assistant->id]);
        }

        // ---- settings ----
        Setting::put('academic_year', config('chi.academic_year'));
        Setting::put('registration_open', '1');
        Setting::put('whatsapp', config('chi.whatsapp'));
        Setting::put('phone', config('chi.phone'));
    }
}
