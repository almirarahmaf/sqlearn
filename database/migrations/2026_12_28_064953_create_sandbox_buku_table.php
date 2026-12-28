<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sandbox_buku', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_sandbox_id')
                ->constrained('student_sandboxes')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('id_buku');

            $table->string('judul');
            $table->string('penulis');
            $table->string('kategori');
            $table->integer('jumlah');
            $table->year('tahun_terbit');

            $table->timestamps();

            $table->unique(['student_sandbox_id', 'id_buku']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sandbox_buku');
    }
};
