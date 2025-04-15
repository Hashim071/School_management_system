<?php

// database/migrations/xxxx_xx_xx_create_manage_classes_table.php

// database/migrations/xxxx_xx_xx_create_manage_classes_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateManageClassesTable extends Migration
{
    public function up()
    {
        Schema::create('manage_classes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('numeric_name');
            $table->foreignId('teacher_id')->constrained('staff')->onDelete('cascade'); // Reference staff table
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('manage_classes');
    }
}
