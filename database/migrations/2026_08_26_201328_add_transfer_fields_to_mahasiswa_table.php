<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->string('kampus_asal')->nullable()->after('jalur_masuk');
            $table->string('prodi_asal')->nullable()->after('kampus_asal');
        });
    }

    public function down(): void
    {
        Schema::table('mahasiswa', function (Blueprint $table) {
            $table->dropColumn(['kampus_asal', 'prodi_asal']);
        });
    }
};