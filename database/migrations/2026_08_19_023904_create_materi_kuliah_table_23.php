<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('materi_kuliah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pertemuan_kuliah_id')->constrained('pertemuan_kuliah')->cascadeOnDelete();
            $table->string('judul_materi');
            $table->string('file_path');
            $table->dateTime('waktu_upload');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('materi_kuliah'); }
};