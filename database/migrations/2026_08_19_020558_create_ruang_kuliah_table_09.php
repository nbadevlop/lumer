<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ruang_kuliah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gedung_id')->constrained('gedung')->restrictOnDelete();
            $table->string('kode_ruang', 20);
            $table->string('nama_ruang');
            $table->integer('lantai');
            $table->integer('kapasitas_kursi');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('ruang_kuliah'); }
};