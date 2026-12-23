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
        Schema::create('evaluation_answers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('evaluation_attempt_id')
                ->constrained('evaluation_attempts')
                ->cascadeOnDelete();

            $table->foreignId('evaluation_question_id')
                ->constrained('evaluation_questions')
                ->cascadeOnDelete();

            $table->enum('selected_answer', ['A', 'B', 'C', 'D', 'E']);

            $table->timestamps();

            $table->unique(
                ['evaluation_attempt_id', 'evaluation_question_id'],
                'unique_attempt_question'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluation_answers');
    }
};
