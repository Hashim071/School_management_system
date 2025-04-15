<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFeeTypesTable extends Migration
{
    public function up()
    {
        Schema::create('fee_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g., Tuition Fee
            $table->decimal('amount', 10, 2); // Add this line
            $table->timestamps();
        });

    }

    public function down()
    {
        Schema::dropIfExists('fee_types');
    }
}
