<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('salary_grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('staff')->onDelete('cascade');
            $table->decimal('basic_salary', 10, 2);
            $table->decimal('house_rent', 10, 2);
            $table->decimal('transport_allowance', 10, 2);
            $table->decimal('medical_allowance', 10, 2);
            $table->decimal('overtime_hourly_rate', 10, 2);
            $table->decimal('overtime_total_hours', 10, 2)->nullable();
            $table->decimal('total_allowance', 10, 2);
            $table->decimal('total_deduction', 10, 2);
            $table->decimal('gross_salary', 10, 2);
            $table->decimal('net_salary', 10, 2);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('salary_grades');
    }
};
