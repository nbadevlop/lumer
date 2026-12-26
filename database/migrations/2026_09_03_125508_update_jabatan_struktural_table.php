<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('jabatan_struktural', function (Blueprint $table) {
            // Relasi ke tabel users untuk akun login khusus Rektor
            $table->foreignId('user_id_jabatan')->nullable()->after('dosen_id')->constrained('users')->nullOnDelete();
            // Kolom untuk menyimpan scan tanda tangan
            $table->string('ttd_path')->nullable()->after('prodi_id');
        });
    }

    public function down(): void {
        Schema::table('jabatan_struktural', function (Blueprint $table) {
            $table->dropForeign(['user_id_jabatan']);
            $table->dropColumn(['user_id_jabatan', 'ttd_path']);
        });
    }
};