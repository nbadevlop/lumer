<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tahun_akademik', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tahun', 10)->unique(); // Contoh: 20261 (2026 Ganjil)
            $table->string('nama_tahun', 50); // Contoh: Ganjil 2026/2027
            $table->boolean('is_aktif')->default(false); // Penentu semester berjalan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tahun_akademik');
    }
};