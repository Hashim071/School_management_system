<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateListExamTable extends Migration
{
    public function up()
    {
        Schema::create('exam_lists', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->date('exam_date');
            $table->foreignId('academic_session_id')->constrained('academic_sessions')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('exam_lists');
    }
}
