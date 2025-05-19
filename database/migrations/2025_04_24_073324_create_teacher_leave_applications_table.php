<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTeacherLeaveApplicationsTable extends Migration
{
    public function up()
    {
        Schema::create('teacher_leave_applications', function (Blueprint $table) { // Correct table name
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->foreignId('leave_type_id')->constrained('leave_types')->onDelete('cascade');
            $table->date('leave_from');
            $table->date('leave_to');
            $table->text('leave_reason');
            $table->enum('status', ['new', 'approved', 'declined'])->default('new'); // Default changed to 'new'
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('teacher_leave_applications'); // Correct table name here too
    }
}
