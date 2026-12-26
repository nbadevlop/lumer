<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('nilai_konversi', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 30);
            $table->foreign('nim')->references('nim')->on('mahasiswa')->cascadeOnDelete();
            $table->foreignId('matkul_id')->constrained('mata_kuliah')->restrictOnDelete();
            $table->string('asal_kampus');
            $table->string('asal_matkul');
            $table->string('nilai_huruf', 2);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('nilai_konversi'); }
};