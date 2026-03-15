<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel 'kelas' (bukan classrooms)
            $table->foreignId('classroom_id')->constrained('kelas')->onDelete('cascade');
            $table->integer('score_floor');
            $table->integer('score_dust');
            $table->integer('score_trash');
            $table->decimal('total_score', 5, 2);
            $table->date('assessment_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};