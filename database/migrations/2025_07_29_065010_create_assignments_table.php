<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('schedule_id')->constrained('schedules')->onDelete('cascade'); // new relation
            $table->foreignId('section_id')->constrained('manage_sections')->onDelete('cascade');
            $table->date('assignment_date');
            $table->date('submission_date');
            $table->string('file')->nullable();
            $table->enum('status', ['Active', 'Inactive'])->default('Active');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
