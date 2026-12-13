<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $t) {
            $t->id();
            $t->string('code', 10)->unique();      // CS / ENG / BUS
            $t->string('name_ar', 120);
            $t->string('name_en', 120);
            $t->string('short_ar', 60)->nullable();
            $t->unsignedTinyInteger('years');      // 4 / 5 / 4
            $t->string('accent', 20)->default('indigo');
            $t->text('description_ar')->nullable();
            $t->timestamps();
        });

        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name', 160);
            $t->string('username', 40)->unique();
            $t->string('email', 160)->nullable()->unique();
            $t->string('password');
            $t->string('role', 20)->default('student')->index(); // student|doctor|assistant|admin
            $t->string('phone', 30)->nullable();
            $t->string('national_id', 24)->nullable();
            $t->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $t->unsignedTinyInteger('year_level')->nullable();
            $t->string('group_code', 20)->nullable();          // section/group inside the year
            $t->string('student_id', 24)->nullable()->unique();
            $t->string('job_title', 120)->nullable();
            $t->string('office_ar', 120)->nullable();
            $t->boolean('is_active')->default(true);
            $t->boolean('must_set_password')->default(false);
            $t->string('setup_token', 64)->nullable()->index();
            $t->timestamp('setup_token_expires_at')->nullable();
            $t->timestamp('last_login_at')->nullable();
            $t->rememberToken();
            $t->timestamps();
        });

        Schema::create('courses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('department_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('year_level');
            $t->string('code', 20)->unique();
            $t->string('name_ar', 160);
            $t->string('name_en', 160);
            $t->unsignedTinyInteger('credits')->default(3);
            $t->boolean('is_project')->default(false);
            $t->string('semester', 10)->default('first'); // first|second|both
            $t->foreignId('doctor_id')->nullable()->constrained('users')->nullOnDelete();
            $t->foreignId('assistant_id')->nullable()->constrained('users')->nullOnDelete();
            $t->text('description_ar')->nullable();
            $t->timestamps();
        });

        Schema::create('course_prerequisites', function (Blueprint $t) {
            $t->id();
            $t->foreignId('course_id')->constrained()->cascadeOnDelete();
            $t->foreignId('prerequisite_id')->constrained('courses')->cascadeOnDelete();
            $t->unique(['course_id', 'prerequisite_id']);
        });

        Schema::create('enrollments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('course_id')->constrained()->cascadeOnDelete();
            $t->string('academic_year', 12);
            $t->string('semester', 10)->default('first');
            $t->string('status', 12)->default('enrolled'); // enrolled|passed|failed|withdrawn
            $t->decimal('final_score', 5, 2)->nullable();
            $t->string('grade', 6)->nullable();
            $t->decimal('grade_points', 3, 2)->nullable();
            $t->timestamp('registered_at')->nullable();
            $t->timestamps();
            $t->unique(['student_id', 'course_id', 'academic_year'], 'enroll_unique');
            $t->index(['course_id', 'academic_year']);
        });

        Schema::create('sheets', function (Blueprint $t) {
            $t->id();
            $t->foreignId('course_id')->constrained()->cascadeOnDelete();
            $t->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $t->string('title', 180);
            $t->text('description')->nullable();
            $t->string('file_path', 255);
            $t->string('file_name', 180);
            $t->unsignedInteger('file_size')->default(0);
            $t->unsignedTinyInteger('max_score')->default(10);
            $t->timestamp('due_at')->nullable();
            $t->boolean('is_published')->default(true);
            $t->timestamps();
        });

        Schema::create('submissions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('sheet_id')->constrained()->cascadeOnDelete();
            $t->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $t->string('file_path', 255);
            $t->string('file_name', 180);
            $t->unsignedInteger('file_size')->default(0);
            $t->timestamp('submitted_at')->nullable();
            $t->decimal('score', 5, 2)->nullable();
            $t->text('feedback')->nullable();
            $t->string('status', 12)->default('submitted'); // submitted|graded
            $t->timestamps();
            $t->unique(['sheet_id', 'student_id'], 'sub_unique');
        });

        Schema::create('attendance_sessions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('course_id')->constrained()->cascadeOnDelete();
            $t->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $t->date('session_date');
            $t->string('title', 160)->nullable();
            $t->timestamps();
            $t->unique(['course_id', 'session_date'], 'att_unique');
        });

        Schema::create('attendance_records', function (Blueprint $t) {
            $t->id();
            $t->foreignId('attendance_session_id')->constrained()->cascadeOnDelete();
            $t->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $t->string('status', 12)->default('present'); // present|absent|late|excused
            $t->string('note', 180)->nullable();
            $t->timestamps();
            $t->unique(['attendance_session_id', 'student_id'], 'att_rec_unique');
        });

        Schema::create('applications', function (Blueprint $t) {
            $t->id();
            $t->string('full_name', 160);
            $t->string('nomination_card', 40)->unique();   // بطاقة الترشيح
            $t->string('national_id', 24);
            $t->string('phone', 30);
            $t->string('email', 160)->nullable();
            $t->date('birth_date')->nullable();
            $t->string('gender', 10)->nullable();
            $t->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $t->string('high_school', 160)->nullable();
            $t->decimal('high_school_grade', 5, 2)->nullable();
            $t->string('address', 255)->nullable();
            $t->string('status', 12)->default('pending'); // pending|approved|rejected
            $t->string('admin_note', 255)->nullable();
            $t->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('reviewed_at')->nullable();
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('generated_username', 40)->nullable();
            $t->string('generated_student_id', 24)->nullable();
            $t->timestamps();
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->id();
            $t->string('key', 60)->unique();
            $t->text('value')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'applications', 'attendance_records', 'attendance_sessions', 'submissions', 'sheets', 'enrollments', 'course_prerequisites', 'courses', 'users', 'departments'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
