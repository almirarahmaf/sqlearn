<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sandbox_pengunjung', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_sandbox_id')
                ->constrained('student_sandboxes')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('id_pengunjung');

            $table->string('nama');
            $table->string('kelas');
            $table->string('keperluan');
            $table->date('tanggal_kunjungan');

            $table->timestamps();

            $table->unique(['student_sandbox_id', 'id_pengunjung']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sandbox_pengunjung');
    }
};
