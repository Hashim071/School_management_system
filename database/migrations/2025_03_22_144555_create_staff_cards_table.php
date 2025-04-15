<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('staff_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->string('card_number')->unique();
            $table->date('issued_date');
            $table->string('image')->nullable(); // ← Add this line
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('staff_cards');
    }
};

