<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Dashboard Operasional TU</h2>
        <p class="text-gray-500 text-sm mt-1">Staf: {{ $profil->nama_lengkap }} | Fakultas: {{ $profil->fakultas->nama_fakultas ?? '-' }}</p>
    </div>

    <!-- KOTAK KPI -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-sky-100 border-t-4 border-t-sky-500">
            <p class="text-xs font-bold text-gray-500 uppercase">Jadwal Kelas Aktif Hari Ini</p>
            <h3 class="text-3xl font-black text-gray-800 mt-2">14 <span class="text-sm font-normal text-gray-500">Kelas Berjalan</span></h3>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-emerald-100 border-t-4 border-t-emerald-500">
            <p class="text-xs font-bold text-gray-500 uppercase">Status Presensi</p>
            <h3 class="text-3xl font-black text-gray-800 mt-2">92% <span class="text-sm font-normal text-emerald-600">Hadir</span></h3>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-orange-100 border-t-4 border-t-orange-500">
            <p class="text-xs font-bold text-gray-500 uppercase">Permintaan Cetak KHS</p>
            <h3 class="text-3xl font-black text-gray-800 mt-2">8 <span class="text-sm font-normal text-gray-500">Dokumen</span></h3>
        </div>
    </div>

    <!-- SHORTCUT MENU -->
    <h3 class="font-bold text-gray-700 mb-4">Manajemen Administratif</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <button class="p-4 bg-white border rounded-xl shadow-sm hover:shadow-md transition text-left border-l-4 border-l-sky-500">
            <span class="block font-bold text-sky-800 mb-1">Plotting Jadwal & Kelas</span>
            <span class="text-xs text-gray-500">Atur ruangan, waktu, dan kapasitas kelas mata kuliah.</span>
        </button>
        <button class="p-4 bg-white border rounded-xl shadow-sm hover:shadow-md transition text-left border-l-4 border-l-teal-500">
            <span class="block font-bold text-teal-800 mb-1">Manajemen Perwalian</span>
            <span class="text-xs text-gray-500">Petakan mahasiswa baru ke Dosen Wali masing-masing.</span>
        </button>
        <button class="p-4 bg-white border rounded-xl shadow-sm hover:shadow-md transition text-left border-l-4 border-l-blue-500">
            <span class="block font-bold text-blue-800 mb-1">Data Mahasiswa</span>
            <span class="text-xs text-gray-500">Manajemen profil, status akademik, dan aktivasi mahasiswa.</span>
        </button>
        <button class="p-4 bg-white border rounded-xl shadow-sm hover:shadow-md transition text-left border-l-4 border-l-orange-500">
            <span class="block font-bold text-orange-800 mb-1">Arsip KRS & KHS</span>
            <span class="text-xs text-gray-500">Rekapitulasi studi, pembukaan gembok KRS, dan validasi dokumen.</span>
        </button>
    </div>
</div>