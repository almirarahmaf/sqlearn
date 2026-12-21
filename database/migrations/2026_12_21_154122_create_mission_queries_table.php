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
        Schema::create('mission_queries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mission_id')
                ->constrained('missions')
                ->cascadeOnDelete();

            $table->string('title')->nullable();
            $table->text('description')->nullable();

            $table->longText('query_content')->nullable();

            $table->boolean('is_editable')->default(true);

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
        Schema::dropIfExists('mission_queries');
    }
};
