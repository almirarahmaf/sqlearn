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
        Schema::create('student_xp_transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_level_progress_id')
                ->constrained('student_level_progress')
                ->cascadeOnDelete();

            $table->foreignId('challenge_id')
                ->nullable()
                ->constrained('challenges')
                ->nullOnDelete();

            $table->enum('type', ['earn', 'spend']);

            $table->unsignedInteger('amount');

            $table->string('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_xp_transactions');
    }
};
