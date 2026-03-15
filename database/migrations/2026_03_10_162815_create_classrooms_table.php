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
        // Saya rapikan isinya agar tidak dobel lagi
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Kolom untuk nama kelas (X RPL 1, dll)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classrooms');
    }
};