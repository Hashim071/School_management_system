<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFeeCollectionsTable extends Migration
{
    public function up()
    {
        Schema::create('fee_collections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('class_id')->constrained('manage_classes')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('admit_students')->onDelete('cascade');
            $table->foreignId('discount_id')->nullable()->constrained('discounts')->nullOnDelete();
            // Other fields
            $table->json('fee_type');
            $table->decimal('fee_amount', 10, 2);
            $table->string('month');
            $table->enum('discount', ['Yes', 'No']);
            $table->enum('status', ['Paid', 'Unpaid']);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('fee_collections');
    }
}
