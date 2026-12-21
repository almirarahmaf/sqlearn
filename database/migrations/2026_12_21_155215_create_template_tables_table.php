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
        Schema::create('template_tables', function (Blueprint $table) {
            $table->id();

            $table->foreignId('database_template_id')
                ->constrained('database_templates')
                ->cascadeOnDelete();

            $table->string('table_name');
            $table->timestamps();

            $table->unique(['database_template_id', 'table_name']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('template_tables');
    }
};
