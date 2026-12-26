<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Dashboard Ketua Program Studi</h2>
        <p class="text-gray-500 text-sm mt-1">Program Studi: {{ $pejabat->prodi->nama_prodi ?? '-' }}</p>
    </div>

    <!-- KOTAK KPI -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-blue-100 border-t-4 border-t-blue-500">
            <p class="text-xs font-bold text-gray-500 uppercase">Total Mahasiswa Aktif</p>
            <h3 class="text-3xl font-black text-gray-800 mt-2">{{ $totalMahasiswa }} <span class="text-sm font-normal text-gray-500">Orang</span></h3>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-emerald-100 border-t-4 border-t-emerald-500">
            <p class="text-xs font-bold text-gray-500 uppercase">Tren Rata-Rata IPK</p>
            <h3 class="text-3xl font-black text-gray-800 mt-2">3.45 <span class="text-sm font-normal text-emerald-600">▲ Naik</span></h3>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-yellow-100 border-t-4 border-t-yellow-500">
            <p class="text-xs font-bold text-gray-500 uppercase">Antrean Konversi Matra</p>
            <h3 class="text-3xl font-black text-gray-800 mt-2">12 <span class="text-sm font-normal text-gray-500">Menunggu</span></h3>
        </div>
    </div>

    <!-- SHORTCUT MENU -->
    <h3 class="font-bold text-gray-700 mb-4">Akses Cepat Penjaminan Mutu</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <button class="p-4 bg-white border rounded-xl shadow-sm hover:shadow-md transition text-left">
            <span class="block font-bold text-blue-800 mb-1">Dosen Wali</span>
            <span class="text-xs text-gray-500">Pantau plot dan beban bimbingan akademik dosen.</span>
        </button>
        <button class="p-4 bg-white border rounded-xl shadow-sm hover:shadow-md transition text-left">
            <span class="block font-bold text-emerald-800 mb-1">Progress KRS & KHS</span>
            <span class="text-xs text-gray-500">Cek rekap studi mahasiswa per semester.</span>
        </button>
        <button class="p-4 bg-white border rounded-xl shadow-sm hover:shadow-md transition text-left">
            <span class="block font-bold text-yellow-800 mb-1">Hasil Konversi</span>
            <span class="text-xs text-gray-500">Tinjau rekam nilai awal mahasiswa transfer.</span>
        </button>
        <button class="p-4 bg-white border rounded-xl shadow-sm hover:shadow-md transition text-left">
            <span class="block font-bold text-purple-800 mb-1">Audit Akademik</span>
            <span class="text-xs text-gray-500">Tinjau absensi, materi, dan distribusi nilai kelas.</span>
        </button>
    </div>
</div>