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
        Schema::create('student_challenge_answers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('challenge_id')
                ->constrained('challenges')
                ->cascadeOnDelete();

            $table->json('submitted_answer')->nullable();

            $table->boolean('is_correct')->default(false);

            $table->unsignedInteger('xp_earned')->default(0);

            $table->unsignedInteger('time_taken_seconds')->default(0);

            $table->text('feedback')->nullable();

            $table->timestamp('submitted_at');

            $table->timestamps();

            $table->unique(['user_id', 'challenge_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_challenge_answers');
    }
};
