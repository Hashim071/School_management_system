<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentLeaveApplicationsTable extends Migration
{
    public function up()
    {
        Schema::create('student_leave_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('manage_classes')->onDelete('cascade');
            $table->foreignId('section_id')->constrained('manage_sections')->onDelete('cascade');
            $table->foreignId('leave_type_id')->constrained('leave_types')->onDelete('cascade');
            $table->foreignId('applicant_id')->constrained('admit_students')->onDelete('cascade');
            $table->date('leave_from');
            $table->date('leave_to');
            $table->text('leave_reason');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('student_leave_applications');
    }
}
