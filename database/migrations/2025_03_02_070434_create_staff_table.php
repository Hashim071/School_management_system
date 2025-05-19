<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('staff_type', ['teacher', 'accountant']);
            $table->string('name');
            $table->string('image')->nullable();
            $table->date('birthday');
            $table->enum('gender', ['Male', 'Female', 'Other']);
            $table->text('address');
            $table->string('phone')->unique();
            $table->string('email')->unique();
            $table->decimal('salary', 10, 2)->default(0.00);
            $table->date('joining_date');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->string('password')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('staff');
    }
};
