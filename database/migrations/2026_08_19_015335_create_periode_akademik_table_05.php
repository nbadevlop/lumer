<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('periode_akademik', function (Blueprint $table) {
            $table->id();
            $table->string('tahun_ajaran', 10); // ex: 2026/2027
            $table->enum('semester', ['Ganjil', 'Genap']);
            $table->date('tgl_mulai_krs');
            $table->date('tgl_akhir_krs');
            $table->boolean('status_aktif')->default(false);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('periode_akademik'); }
};