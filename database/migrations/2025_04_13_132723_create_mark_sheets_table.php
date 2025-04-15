<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMarkSheetsTable extends Migration
{
    public function up()
    {
        Schema::create('mark_sheets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_session_id')->constrained()->onDelete('cascade');
            $table->foreignId('exam_id')->constrained('exam_lists')->onDelete('cascade');
            $table->foreignId('class_id')->constrained('manage_classes')->onDelete('cascade');
            $table->foreignId('section_id')->constrained('manage_sections')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('admit_students')->onDelete('cascade');
            $table->string('subject_name');
            $table->integer('total_marks');
            $table->integer('obtain_marks');
            $table->string('grade');

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mark_sheets');
    }
}

