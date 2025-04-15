<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdmitCardStudentTable extends Migration
{
    public function up()
    {
        Schema::create('admit_card_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->constrained('manage_classes')->onDelete('cascade');
            $table->foreignId('section_id')->constrained('manage_sections')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('admit_students')->onDelete('cascade');
            $table->foreignId('exam_id')->constrained('exam_lists')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('admit_card_student');
    }
}
