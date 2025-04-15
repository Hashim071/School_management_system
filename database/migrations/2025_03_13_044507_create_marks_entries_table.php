<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('marks_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('admit_students')->onDelete('cascade');
            $table->foreignId('class_id')->constrained('manage_classes')->onDelete('cascade');
            $table->foreignId('exam_id')->constrained('exam_lists')->onDelete('cascade');
            $table->foreignId('subject_id')->constrained('subjects')->onDelete('cascade');
            $table->integer('obtained_marks');
            $table->integer('total_marks');
            $table->decimal('percentage', 5, 2);
            $table->string('grade'); // Add grade column
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('marks_entries');
    }
};
