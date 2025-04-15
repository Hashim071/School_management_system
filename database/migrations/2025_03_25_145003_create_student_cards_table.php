<?php

// database/migrations/xxxx_xx_xx_create_student_cards_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStudentCardsTable extends Migration
{
    public function up(): void
    {
        Schema::create('student_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_id')->nullable()->constrained('manage_classes')->onDelete('cascade');
            $table->foreignId('section_id')->nullable()->constrained('manage_sections')->onDelete('cascade'); // ✅ New
            $table->foreignId('student_id')->constrained('admit_students')->onDelete('cascade');
            $table->string('card_number')->unique();
            $table->date('issued_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_cards');
    }
}

