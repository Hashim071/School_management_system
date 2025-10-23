<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('student_attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('admit_students')->onDelete('cascade');
            $table->foreignId('schedule_id')->constrained('schedules')->onDelete('cascade'); // ✅ correct link
            $table->date('date');
            $table->enum('status', ['present', 'late', 'absent'])->default('absent');
            $table->string('email')->nullable();
            $table->string('phone_number')->nullable();
            $table->integer('roll_no')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_attendance');
    }
};
