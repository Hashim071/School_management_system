<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdmitStudentsTable extends Migration
{
    public function up()
    {
        Schema::create('admit_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('class_id')->constrained('manage_classes')->onDelete('cascade');
            $table->foreignId('section_id')->constrained('manage_sections')->onDelete('cascade');
            $table->string('image')->nullable();
            $table->string('name');
            $table->string('guardian');
            $table->integer('roll_no');
            $table->date('birthday');
            $table->enum('gender', ['Male', 'Female', 'Other']);
            $table->text('address'); // ✅ Keep only one
            $table->string('phone_number');
            $table->string('email')->unique();
            $table->string('password');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('admit_students');
    }
}
