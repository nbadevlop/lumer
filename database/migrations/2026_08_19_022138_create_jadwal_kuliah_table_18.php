<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('jadwal_kuliah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('periode_akademik_id')->constrained('periode_akademik')->restrictOnDelete();
            $table->foreignId('matkul_id')->constrained('mata_kuliah')->restrictOnDelete();
            $table->foreignId('dosen_pengajar_id')->constrained('dosen')->restrictOnDelete();
            $table->foreignId('ruang_kuliah_id')->constrained('ruang_kuliah')->restrictOnDelete();
            $table->string('hari', 10);
            $table->time('jam_mulai'); // Format 24 Jam
            $table->time('jam_selesai'); // Format 24 Jam
            $table->integer('kuota_kelas');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('jadwal_kuliah'); }
};