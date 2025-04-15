<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('accountants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            // Accountant-specific attributes
            $table->string('certification')->nullable();
            $table->string('specialization')->nullable(); // Added specialization field
            $table->integer('experience_years')->default(0); // Optional: If you want to include experience like in the teacher's table
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('accountants');
    }
};
