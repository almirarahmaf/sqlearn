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
        Schema::create('challenges', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mission_id')
                ->constrained('missions')
                ->cascadeOnDelete();

            $table->string('title');
            $table->text('instruction')->nullable();
            $table->text('question');

            $table->enum('question_type', [
                'text',
                'boolean',
                'single_choice',
                'multiple_choice',
            ]);

            $table->json('options')->nullable();
            $table->json('correct_answer')->nullable();

            $table->text('explanation')->nullable();

            $table->unsignedInteger('xp_reward')->default(0);

            $table->text('hint_content')->nullable();

            $table->unsignedInteger('order');

            $table->timestamps();

            $table->unique(['mission_id', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('challenges');
    }
};
