<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateManageSectionsTable extends Migration
{
    public function up()
    {
        Schema::create('manage_sections', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('class_id')->constrained('manage_classes')->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('staff')->onDelete('cascade'); // Reference staff table
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('manage_sections');
    }
}
