<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $t) {
            $t->id();
            $t->string('name', 60)->unique();
            $t->string('building', 60)->nullable();
            $t->unsignedSmallInteger('capacity')->default(40);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('time_slots', function (Blueprint $t) {
            $t->id();
            $t->string('label', 40);
            $t->time('start_time');
            $t->time('end_time');
            $t->unsignedTinyInteger('position')->default(1);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('course_schedules', function (Blueprint $t) {
            $t->id();
            $t->foreignId('course_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('day'); // 1 = Sunday ... 5 = Thursday
            $t->foreignId('time_slot_id')->constrained()->cascadeOnDelete();
            $t->foreignId('room_id')->constrained()->cascadeOnDelete();
            $t->foreignId('doctor_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('kind', 12)->default('lecture');
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();

            // a room and a doctor can each only be in one place at a time
            $t->unique(['room_id', 'day', 'time_slot_id'], 'tt_room_unique');
            $t->unique(['doctor_id', 'day', 'time_slot_id'], 'tt_doctor_unique');
        });

        // defaults the admin can change later
        $now = now();
        foreach (range(1, 10) as $i) {
            DB::table('rooms')->insert([
                'name' => 'قاعة ' . (100 + $i),
                'building' => $i <= 5 ? 'المبنى الرئيسي' : 'مبنى المعامل',
                'capacity' => $i <= 5 ? 60 : 35,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $slots = [
            ['08:30 - 10:00', '08:30:00', '10:00:00'],
            ['10:15 - 11:45', '10:15:00', '11:45:00'],
            ['12:00 - 13:30', '12:00:00', '13:30:00'],
            ['13:45 - 15:15', '13:45:00', '15:15:00'],
            ['15:30 - 17:00', '15:30:00', '17:00:00'],
            ['17:15 - 18:45', '17:15:00', '18:45:00'],
        ];
        foreach ($slots as $i => [$label, $start, $end]) {
            DB::table('time_slots')->insert([
                'label' => $label,
                'start_time' => $start,
                'end_time' => $end,
                'position' => $i + 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('course_schedules');
        Schema::dropIfExists('time_slots');
        Schema::dropIfExists('rooms');
    }
};
