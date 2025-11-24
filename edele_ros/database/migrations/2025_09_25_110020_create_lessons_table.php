<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->timestamp('datetime');
            $table->integer('duration'); // in minutes
            $table->text('lesson_goal');
            $table->string('location', 50)->default('Main Arena');
            $table->enum('status', ['scheduled', 'completed', 'canceled'])->default('scheduled');
            $table->boolean('is_exam')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};
