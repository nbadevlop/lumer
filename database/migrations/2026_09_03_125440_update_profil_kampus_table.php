<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('profil_kampus', function (Blueprint $table) {
            $table->dropColumn(['nama_rektor_aktif', 'nip_rektor_aktif']);
            $table->string('kota_kampus', 100)->after('alamat')->nullable(); // Contoh: Surabaya
        });
    }

    public function down(): void {
        Schema::table('profil_kampus', function (Blueprint $table) {
            $table->string('nama_rektor_aktif')->nullable();
            $table->string('nip_rektor_aktif')->nullable();
            $table->dropColumn('kota_kampus');
        });
    }
};