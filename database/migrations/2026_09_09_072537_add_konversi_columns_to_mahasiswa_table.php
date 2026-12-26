<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('mahasiswa', function (Blueprint $table) {
            // Blok Nilai Konversi
            $table->integer('sks_konversi')->default(0)->after('ipk_terakhir');
            $table->float('mutu_konversi')->default(0)->after('sks_konversi');
            $table->float('ipk_konversi')->default(0)->after('mutu_konversi');
            
            // Blok Nilai Lokal (Kampus Baru)
            $table->integer('sks_lokal')->default(0)->after('ipk_konversi');
            $table->float('mutu_lokal')->default(0)->after('sks_lokal');
            $table->float('ipk_lokal')->default(0)->after('mutu_lokal');
            
            // Gabungan
            $table->float('total_mutu_gabungan')->default(0)->after('ipk_lokal');
        });
    }

    public function down(): void {
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->dropColumn([
                'sks_konversi', 'mutu_konversi', 'ipk_konversi',
                'sks_lokal', 'mutu_lokal', 'ipk_lokal', 'total_mutu_gabungan'
            ]);
        });
    }
};