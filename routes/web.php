<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Rektor\Doswal\Index as RektorDoswal;
use App\Livewire\Akademik\Jadwal\Index as SharedJadwal;
use App\Livewire\Dekan\Doswal\Index as DekanDoswal;
use App\Livewire\Kaprodi\Audit\KrsIndex as AuditKrs;
use App\Livewire\Kaprodi\Audit\KhsIndex as AuditKhs;
use App\Livewire\Kaprodi\Audit\KonversiIndex as AuditKonversi;
use App\Livewire\Admin\Struktural\Index as AdminStruktural;
use App\Livewire\Kaprodi\Dashboard\Index as KaprodiDashboard;
use App\Livewire\Dekan\Dashboard\Index as DekanDashboard;
use App\Livewire\TuFakultas\Dashboard\Index as TuDashboard;
use App\Livewire\Mahasiswa\Konversi\Cetak as MhsCetakKonversi;
use App\Livewire\Dosen\Perwalian\Index as DosenPerwalian;
use App\Livewire\Dosen\Perkuliahan\Index as DosenPerkuliahan;
use App\Livewire\Admin\Konversi\Index as AdminKonversiIndex;
use App\Livewire\Admin\Konversi\Input as AdminKonversiInput;
use App\Livewire\Dosen\Perkuliahan\Absensi as DosenAbsensi;
use App\Livewire\Mahasiswa\Khs\Index as MhsKhs;
use App\Livewire\Mahasiswa\Khs\Cetak as MhsCetakKhs;
use App\Livewire\Mahasiswa\Krs\Cetak as MhsCetakKrs;
use App\Livewire\Mahasiswa\Jadwal\Index as MhsJadwal;
use App\Livewire\Dosen\Dashboard\Index as DosenDashboard;
use App\Livewire\Mahasiswa\Krs\Index as MhsKrs;
use App\Livewire\Dosen\Penilaian\Input as DosenInputNilai;
use App\Livewire\Admin\MataKuliah\Index as MataKuliahIndex;
use App\Livewire\Admin\Kelas\Index as MasterKelasIndex;
use App\Livewire\Auth\GantiPassword;
use App\Livewire\Admin\KonfigurasiAkademik\Index as KonfigurasiAkademik;
use App\Livewire\Dashboard\Index;
use App\Livewire\Admin\Fakultas\Index as FakultasIndex;
use App\Livewire\Admin\Prodi\Index as ProdiIndex;
use App\Livewire\Admin\Gedung\Index as GedungIndex;
use App\Livewire\Admin\RuangKuliah\Index as RuangIndex;
use App\Livewire\Admin\Dosen\Index as DosenIndex;
use App\Livewire\Admin\KelasPerwalian\Index as KelasIndex;
use App\Livewire\Admin\Mahasiswa\Index as MahasiswaIndex;
use App\Livewire\Admin\TahunAkademik\Index as TahunAkademikIndex;
use App\Livewire\Admin\JadwalKuliah\Index as JadwalKuliahIndex;
use App\Livewire\Mahasiswa\Dashboard\Index as MhsDashboard;
use App\Livewire\Admin\ProfilKampus\Index as ProfilKampus;
use App\Livewire\Admin\PenetapanRektor\Index as PenetapanRektor;
use App\Livewire\Admin\TemplateKtm\Index as TemplateKtm;
use App\Livewire\Rektor\Dashboard\Index as RektorDashboard;
use App\Livewire\Mahasiswa\Ktm\Index as MahasiswaKtm;
use App\Livewire\Kaprodi\Doswal\Index as KaprodiDoswal;

// Kita akan panggil controller (Livewire) lain nantinya di sini

// ----------------------------------------------------
// ZONA PUBLIK (Hanya untuk tamu yang belum login)
// ----------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/', Login::class)->name('login');
});

// ----------------------------------------------------
// ZONA WAJIB LOGIN (Satpam Lapis 1)
// ----------------------------------------------------
Route::middleware('auth')->group(function () {

    // Rute pengecualian: Halaman Ganti Password Default
    // (Bebas dari cegatan Satpam Lapis 2 agar user bisa akses formnya)
    Route::get('/ganti-password', GantiPassword::class)->name('ganti-password');


    // ----------------------------------------------------
    // ZONA AMAN (Lolos Lapis 1 dan Lapis 2)
    // ----------------------------------------------------
    Route::middleware('force.password')->group(function () {

        // Global Dashboard Redirection
        Route::get('/dashboard', Index::class)->name('dashboard');


        // ZONA ADMIN KAMPUS (Lolos Lapis 1, 2, dan 3)
        Route::middleware('role:Admin Kampus')->prefix('admin')->group(function () {
            Route::get('/master-data', function() { return "Ruang Admin"; });
            Route::get('/master-fakultas', FakultasIndex::class)->name('admin.fakultas');
            Route::get('/master-prodi', ProdiIndex::class)->name('admin.prodi');
            Route::get('/master-gedung', GedungIndex::class)->name('admin.gedung');
            Route::get('/master-ruang', RuangIndex::class)->name('admin.ruang');
            Route::get('/master-dosen', DosenIndex::class)->name('admin.dosen');
            Route::get('/master-kelas', KelasIndex::class)->name('admin.kelas');
            Route::get('/master-kelas-angkatan', MasterKelasIndex::class)->name('admin.kelas.master');
            Route::get('/master-mahasiswa', MahasiswaIndex::class)->name('admin.mahasiswa');
            Route::get('/master-tahun-akademik', TahunAkademikIndex::class)->name('admin.tahun_akademik');
            Route::get('/master-mata-kuliah', MataKuliahIndex::class)->name('admin.mata_kuliah');
            Route::get('/jadwal-kuliah', JadwalKuliahIndex::class)->name('admin.jadwal_kuliah');
            Route::get('/profil-kampus', ProfilKampus::class)->name('admin.profil_kampus');
            Route::get('/penetapan-rektor', PenetapanRektor::class)->name('admin.penetapan_rektor');
            Route::get('/template-ktm', TemplateKtm::class)->name('admin.template_ktm');
            Route::get('/master-akademik', KonfigurasiAkademik::class)->name('admin.master_akademik');
            Route::get('/konversi', AdminKonversiIndex::class)->name('admin.konversi.index');
            Route::get('/konversi/input/{nim}', AdminKonversiInput::class)->name('admin.konversi.input');
            Route::get('/struktural', AdminStruktural::class)->name('admin.struktural');
        });

        // ZONA MAHASISWA
        Route::middleware('role:Mahasiswa')->prefix('mhs')->group(function () {
            Route::get('/dashboard', MhsDashboard::class)->name('mhs.dashboard');
            Route::get('/krs', MhsKrs::class)->name('mhs.krs'); // <-- Tambahkan baris ini
            Route::get('/ktm', MahasiswaKtm::class)->name('mhs.ktm');
            Route::get('/krs/cetak/{id}', MhsCetakKrs::class)->name('mhs.krs.cetak');
            Route::get('/jadwal', MhsJadwal::class)->name('mhs.jadwal');
            Route::get('/khs', MhsKhs::class)->name('mhs.khs');
            Route::get('/khs/cetak/{id}', MhsCetakKhs::class)->name('mhs.khs.cetak');
            Route::get('/konversi/cetak', MhsCetakKonversi::class)->name('mhs.konversi.cetak');
        });

        // ZONA DOSEN
        Route::middleware('role:Dosen')->prefix('dosen')->group(function () {
            Route::get('/jadwal', function() { return "Ruang Mengajar Dosen"; });
            Route::get('/dashboard', DosenDashboard::class)->name('dosen.dashboard');
            Route::get('/perwalian', DosenPerwalian::class)->name('dosen.perwalian'); 
            Route::get('/perkuliahan', DosenPerkuliahan::class)->name('dosen.perkuliahan');
            Route::get('/perkuliahan/absensi/{id}', DosenAbsensi::class)->name('dosen.absensi');
            Route::get('/penilaian/input/{id}', DosenInputNilai::class)->name('dosen.input_nilai');
        });
   
        // Route Rektor (Eksekutif)
        Route::middleware(['auth'])->prefix('rektor')->group(function () {
                Route::get('/dashboard', RektorDashboard::class)->name('rektor.dashboard');
                // Rute utama plotting doswal rektor
                Route::get('/plotting-doswal', RektorDoswal::class)->name('rektor.doswal');

                // Hak akses audit universal untuk Rektor
                Route::get('/audit/krs/{id}', AuditKrs::class)->name('rektor.audit.krs');
                Route::get('/audit/khs/{id}', AuditKhs::class)->name('rektor.audit.khs');
                Route::get('/audit/konversi/{id}', AuditKonversi::class)->name('rektor.audit.konversi');
                Route::get('/jadwal-kuliah', SharedJadwal::class)->name('rektor.jadwal');
        });
        
                // Rute Kaprodi
        Route::middleware(['auth', 'role:Kaprodi'])->prefix('kaprodi')->group(function () {
            Route::get('/dashboard', KaprodiDashboard::class)->name('kaprodi.dashboard');
            Route::get('/plotting-doswal', KaprodiDoswal::class)->name('kaprodi.doswal');
            Route::get('/krs/{id}', AuditKrs::class)->name('kaprodi.audit.krs');
            Route::get('/khs/{id}', AuditKhs::class)->name('kaprodi.audit.khs');
            Route::get('/konversi/{id}', AuditKonversi::class)->name('kaprodi.audit.konversi');
                            Route::get('/jadwal-kuliah', SharedJadwal::class)->name('kaprodi.jadwal');

        });

        // Rute Dekan
        Route::middleware(['auth', 'role:Dekan'])->prefix('dekan')->group(function () {
            Route::get('/dashboard', DekanDashboard::class)->name('dekan.dashboard');
            Route::get('/plotting-doswal', DekanDoswal::class)->name('dekan.doswal');

            // Dekan memiliki hak akses penuh untuk mengaudit KRS, KHS, dan Konversi mahasiswa fakultasnya
            Route::get('/audit/krs/{id}', AuditKrs::class)->name('dekan.audit.krs');
            Route::get('/audit/khs/{id}', AuditKhs::class)->name('dekan.audit.khs');
            Route::get('/audit/konversi/{id}', AuditKonversi::class)->name('dekan.audit.konversi');
            Route::get('/jadwal-kuliah', SharedJadwal::class)->name('dekan.jadwal');
        });

        // Rute TU Fakultas (Admin Fak)
        Route::middleware(['auth', 'role:Admin Fak'])->prefix('tu-fakultas')->group(function () {
            Route::get('/dashboard', TuDashboard::class)->name('tu.dashboard');
        });


    });
});