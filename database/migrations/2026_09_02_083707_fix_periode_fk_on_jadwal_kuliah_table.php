<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_kuliah', function (Blueprint $table) {
            // 1. Hapus ikatan Foreign Key yang salah (mengarah ke periode_akademik)
            $table->dropForeign(['periode_akademik_id']);
            
            // 2. Buat ikatan baru yang benar (mengarah ke tahun_akademik)
            $table->foreign('periode_akademik_id')
                  ->references('id')
                  ->on('tahun_akademik')
                  ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('jadwal_kuliah', function (Blueprint $table) {
            $table->dropForeign(['periode_akademik_id']);
            $table->foreign('periode_akademik_id')->references('id')->on('periode_akademik')->restrictOnDelete();
        });
    }
};