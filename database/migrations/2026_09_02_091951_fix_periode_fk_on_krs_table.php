<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('krs', function (Blueprint $table) {
            // 1. Hapus Foreign Key lama yang mengarah ke tabel periode_akademik
            $table->dropForeign(['periode_akademik_id']);
            
            // 2. Buat Foreign Key baru yang mengarah ke tabel tahun_akademik
            $table->foreign('periode_akademik_id')
                  ->references('id')
                  ->on('tahun_akademik')
                  ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('krs', function (Blueprint $table) {
            $table->dropForeign(['periode_akademik_id']);
            $table->foreign('periode_akademik_id')->references('id')->on('periode_akademik')->restrictOnDelete();
        });
    }
};