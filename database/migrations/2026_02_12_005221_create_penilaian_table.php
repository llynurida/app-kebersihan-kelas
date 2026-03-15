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
        Schema::create('penilaian', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel kelas
            $table->foreignId('kelas_id')
                  ->constrained('kelas')
                  ->onDelete('cascade');

            // Relasi ke tabel users (penilai)
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Periode penilaian
            $table->integer('minggu_ke');
            $table->integer('tahun');

            // Total nilai akhir
            $table->decimal('total_nilai', 8, 2)->default(0);

            $table->timestamps();

            // Supaya 1 kelas tidak bisa dinilai 2x di minggu & tahun yang sama
            $table->unique(['kelas_id', 'minggu_ke', 'tahun']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penilaian');
    }
};
