<div>
    <!-- Header Welcome -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Selamat Datang, {{ $mahasiswa->nama_lengkap }}!</h1>
        <p class="text-gray-500 mt-1">Sistem Informasi Akademik LUMINAR - Panel Mahasiswa</p>
    </div>
    <!-- Pengecekan Jalur Masuk -->
    @if($mahasiswa->jalur_masuk === 'Reguler')
        <!-- Tampilan khusus Reguler (Grid 3 Kolom) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="bg-blue-900 text-white p-5 rounded-xl shadow-sm">
                <p class="text-xs font-bold text-blue-200 uppercase">IPK Kumulatif</p>
                <h3 class="text-3xl font-black mt-1">{{ number_format($mahasiswa->ipk_terakhir, 2) }}</h3>
            </div>
            <div class="bg-emerald-600 text-white p-5 rounded-xl shadow-sm">
                <p class="text-xs font-bold text-emerald-200 uppercase">IPS Semester Ini</p>
                <h3 class="text-3xl font-black mt-1">{{ number_format($mahasiswa->krs->first()->khs->ips_semester ?? 0, 2) }}</h3>
            </div>
            <div class="bg-yellow-500 text-white p-5 rounded-xl shadow-sm">
                <p class="text-xs font-bold text-yellow-100 uppercase">Total SKS Lulus</p>
                <h3 class="text-3xl font-black mt-1">{{ $mahasiswa->total_sks_lulus }} <span class="text-sm font-normal">SKS</span></h3>
            </div>
        </div>

    @elseif($mahasiswa->jalur_masuk === 'Transfer')
        <!-- Tampilan khusus Transfer (Kelompok Nilai Lengkap) -->
        <div class="space-y-6 mb-6">
            <!-- Kelompok Nilai Gabungan & Semester -->
            <div>
                <h4 class="text-sm font-bold text-gray-600 uppercase tracking-wider mb-3">Nilai Gabungan & Semester</h4>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- IPK Terakhir (Gabungan) -->
                    <div class="bg-blue-900 text-white p-5 rounded-xl shadow-sm">
                        <p class="text-xs font-bold text-blue-200 uppercase">IPK Terakhir (Gabungan)</p>
                        <h3 class="text-3xl font-black mt-1">{{ number_format($mahasiswa->ipk_terakhir, 2) }}</h3>
                    </div>

                    <!-- IPS Semester Ini (Dipertahankan) -->
                    <div class="bg-emerald-600 text-white p-5 rounded-xl shadow-sm">
                        <p class="text-xs font-bold text-emerald-200 uppercase">IPS Semester Ini</p>
                        <h3 class="text-3xl font-black mt-1">{{ number_format($mahasiswa->krs->first()->khs->ips_semester ?? 0, 2) }}</h3>
                    </div>

                    <!-- Total SKS Lulus -->
                    <div class="bg-yellow-500 text-white p-5 rounded-xl shadow-sm">
                        <p class="text-xs font-bold text-yellow-100 uppercase">Total SKS Lulus</p>
                        <h3 class="text-3xl font-black mt-1">{{ $mahasiswa->total_sks_lulus }} <span class="text-sm font-normal">SKS</span></h3>
                    </div>

                    <!-- Total Mutu Gabungan -->
                    <div class="bg-purple-600 text-white p-5 rounded-xl shadow-sm">
                        <p class="text-xs font-bold text-purple-200 uppercase">Total Mutu Gabungan</p>
                        <h3 class="text-3xl font-black mt-1">{{ $mahasiswa->total_mutu_gabungan }}</h3>
                    </div>
                </div>
            </div>

           <!-- Wrapper 1 Baris 2 Kotak -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- Kotak Kelompok Nilai Lokal -->
    <div class="border border-gray-200 p-6 rounded-2xl bg-white">
        <h4 class="text-sm font-bold text-gray-600 uppercase tracking-wider mb-5 text-center">Nilai Lokal</h4>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-indigo-600 text-white p-5 rounded-xl shadow-sm flex flex-col items-center justify-center text-center">
                <p class="text-xs font-bold text-indigo-200 uppercase">IPK</p>
                <h3 class="text-3xl font-black mt-1">{{ number_format($mahasiswa->ipk_lokal, 2) }}</h3>
            </div>

            <div class="bg-indigo-700 text-white p-5 rounded-xl shadow-sm flex flex-col items-center justify-center text-center">
                <p class="text-xs font-bold text-indigo-200 uppercase">SKS</p>
                <h3 class="text-3xl font-black mt-1">{{ $mahasiswa->sks_lokal }} <span class="text-sm font-normal">SKS</span></h3>
            </div>

            <div class="bg-indigo-800 text-white p-5 rounded-xl shadow-sm flex flex-col items-center justify-center text-center">
                <p class="text-xs font-bold text-indigo-200 uppercase">Mutu</p>
                <h3 class="text-3xl font-black mt-1">{{ $mahasiswa->mutu_lokal }}</h3>
            </div>
        </div>
    </div>

    <!-- Kotak Kelompok Nilai Konversi -->
    <div class="border border-gray-200 p-6 rounded-2xl bg-white">
        <h4 class="text-sm font-bold text-gray-600 uppercase tracking-wider mb-5 text-center">Nilai Konversi</h4>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-teal-600 text-white p-5 rounded-xl shadow-sm flex flex-col items-center justify-center text-center">
                <p class="text-xs font-bold text-teal-200 uppercase">IPK</p>
                <h3 class="text-3xl font-black mt-1">{{ number_format($mahasiswa->ipk_konversi, 2) }}</h3>
            </div>

            <div class="bg-teal-700 text-white p-5 rounded-xl shadow-sm flex flex-col items-center justify-center text-center">
                <p class="text-xs font-bold text-teal-200 uppercase">SKS</p>
                <h3 class="text-3xl font-black mt-1">{{ $mahasiswa->sks_konversi }} <span class="text-sm font-normal">SKS</span></h3>
            </div>

            <div class="bg-teal-800 text-white p-5 rounded-xl shadow-sm flex flex-col items-center justify-center text-center">
                <p class="text-xs font-bold text-teal-200 uppercase">Mutu</p>
                <h3 class="text-3xl font-black mt-1">{{ $mahasiswa->mutu_konversi }}</h3>
            </div>
        </div>
    </div>

</div>
        </div>
    @endif

    <!-- ALERT: Mahasiswa Transfer Belum Konversi -->
    @if($mahasiswa->jalur_masuk === 'Transfer' && $mahasiswa->status_konversi === 'Belum')
        <div class="bg-red-50 border-l-4 border-red-500 p-5 rounded-r-lg shadow-sm mb-8 flex items-start gap-4">
            <div class="bg-red-100 p-2 rounded-full">
                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div>
                <h3 class="text-lg font-bold text-red-800">Status Akademik Terkunci!</h3>
                <p class="text-red-700 mt-1">Anda tercatat sebagai <strong>Mahasiswa Transfer / Pindahan</strong>. Proses pengisian KRS (Kartu Rencana Studi) Anda saat ini dikunci karena Admin Pusat belum menyelesaikan proses konversi nilai dari kampus lama Anda. Silakan hubungi BAAK untuk info lebih lanjut.</p>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Kartu Identitas Mahasiswa -->
        <div class="md:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-blue-600 px-6 py-4">
                <h3 class="text-white font-bold flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Profil Akademik
                </h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-y-4 gap-x-8">
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">NIM</p>
                        <p class="text-lg font-bold text-gray-900">{{ $mahasiswa->nim }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Program Studi</p>
                        <p class="text-sm font-bold text-blue-700">{{ $mahasiswa->prodi ? $mahasiswa->prodi->nama_prodi : '-' }} {{ $mahasiswa->prodi ? $mahasiswa->prodi->jenjang : '-' }}</p>
                        <p class="text-xs text-gray-500">{{ $mahasiswa->prodi && $mahasiswa->prodi->fakultas ? $mahasiswa->prodi->fakultas->nama_fakultas : '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Kelas</p>
                        <p class="text-sm font-bold text-gray-800">{{ $mahasiswa->perwalian && $mahasiswa->perwalian->kelas ? $mahasiswa->perwalian->kelas->angkatan : 'Belum ada Angkatan' }}  {{ $mahasiswa->perwalian && $mahasiswa->perwalian->kelas ? $mahasiswa->perwalian->kelas->nama_kelas : 'Belum ada kelas' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-wider mb-1">Dosen Wali (PA)</p>
                        <p class="text-sm font-bold text-teal-600">{{ $mahasiswa->perwalian && $mahasiswa->perwalian->dosenWali ? $mahasiswa->perwalian->dosenWali->nama_dosen : 'Belum ditetapkan' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kartu Info Semester Aktif -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col justify-center items-center text-center">
            <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <h3 class="text-gray-500 font-bold uppercase text-xs tracking-wider mb-1">Semester Aktif Saat Ini</h3>
            
            @if($periodeAktif)
                <p class="text-2xl font-bold text-gray-900">{{ $periodeAktif->nama_tahun }}</p>
                <span class="mt-2 bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold border border-green-200">{{ $mahasiswa->semester_berjalan }}</span>
            @else
                <p class="text-lg font-bold text-red-600">Sistem Sedang Libur</p>
                <p class="text-xs text-gray-500 mt-2">Tidak ada periode akademik yang aktif.</p>
            @endif
        </div>

    </div>
</div>