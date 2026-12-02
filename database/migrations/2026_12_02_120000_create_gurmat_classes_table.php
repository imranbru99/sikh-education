<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gurmat_classes', function (Blueprint $table) {
            $table->id();
            $table->string('class_name');
            $table->string('text_name');
            $table->string('teacher_name');
            $table->date('taught_on')->nullable();
            $table->string('homework_pauri');
            $table->boolean('ready')->default(false);
            $table->text('plan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gurmat_classes');
    }
};
