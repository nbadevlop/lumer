<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('nilai_konversi', function (Blueprint $table) {
            // Buang kolom redundan
            $table->dropColumn('asal_kampus');
            
            // Ubah nama kolom agar lebih spesifik
            $table->renameColumn('asal_matkul', 'nama_mk_asal');
            
            // Tambahkan kolom baru sesuai rancangan
            $table->string('kode_mk_asal')->after('matkul_id');
            $table->integer('sks_diakui')->after('nama_mk_asal'); // Setelah di-rename
            $table->float('nilai_angka')->nullable()->after('sks_diakui');
            $table->float('bobot')->default(0)->after('nilai_huruf');
            $table->float('total_mutu')->default(0)->after('bobot');
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete()->after('total_mutu');
        });
    }

    public function down(): void {
        Schema::table('nilai_konversi', function (Blueprint $table) {
            $table->string('asal_kampus')->after('matkul_id');
            $table->renameColumn('nama_mk_asal', 'asal_matkul');
            $table->dropForeign(['admin_id']);
            $table->dropColumn(['kode_mk_asal', 'sks_diakui', 'nilai_angka', 'bobot', 'total_mutu', 'admin_id']);
        });
    }
};