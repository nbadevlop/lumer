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
        Schema::create('kelas', function (Blueprint $table) {
            $table->id();
            // Relasi ke Prodi
            $table->foreignId('prodi_id')->constrained('program_studi')->cascadeOnDelete();
            // Kolom Angkatan dan Nama Kelas
            $table->year('angkatan'); // Format tahun, misal: 2023
            $table->string('nama_kelas'); // Misal: A, B, atau TI-A
            $table->string('singkatan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
