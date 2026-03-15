<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_penilaian', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel penilaian
            $table->foreignId('penilaian_id')
                  ->constrained('penilaian')
                  ->onDelete('cascade');

            // Relasi ke tabel kriteria
            $table->foreignId('kriteria_id')
                  ->constrained('kriteria')
                  ->onDelete('cascade');

            // Nilai untuk kriteria tersebut (0-100)
            $table->integer('nilai');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penilaian');
    }
};
