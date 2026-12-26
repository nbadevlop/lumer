<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Dashboard Dekan Fakultas</h2>
        <p class="text-gray-500 text-sm mt-1">Fakultas: {{ $pejabat->fakultas->nama_fakultas ?? '-' }}</p>
    </div>

    <!-- KOTAK KPI -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-indigo-100 border-t-4 border-t-indigo-500">
            <p class="text-xs font-bold text-gray-500 uppercase">Total Mahasiswa Fakultas</p>
            <h3 class="text-3xl font-black text-gray-800 mt-2">1,240</h3>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-purple-100 border-t-4 border-t-purple-500">
            <p class="text-xs font-bold text-gray-500 uppercase">Rasio Dosen : Mahasiswa</p>
            <h3 class="text-3xl font-black text-gray-800 mt-2">1 : 35 <span class="text-sm font-normal text-emerald-600">Ideal</span></h3>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-emerald-100 border-t-4 border-t-emerald-500">
            <p class="text-xs font-bold text-gray-500 uppercase">Kelulusan Tepat Waktu</p>
            <h3 class="text-3xl font-black text-gray-800 mt-2">78%</h3>
        </div>
    </div>

    <!-- SHORTCUT MENU -->
    <h3 class="font-bold text-gray-700 mb-4">Pengawasan Strategis</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <button class="p-4 bg-white border rounded-xl shadow-sm hover:shadow-md transition text-left">
            <span class="block font-bold text-indigo-800 mb-1">Rekap Lintas Prodi</span>
            <span class="text-xs text-gray-500">Perbandingan demografi dan IPK antar Program Studi.</span>
        </button>
        <button class="p-4 bg-white border rounded-xl shadow-sm hover:shadow-md transition text-left">
            <span class="block font-bold text-purple-800 mb-1">Kinerja Dosen Wali</span>
            <span class="text-xs text-gray-500">Penelusuran keaktifan dan kualitas perwalian mahasiswa.</span>
        </button>
        <button class="p-4 bg-white border rounded-xl shadow-sm hover:shadow-md transition text-left">
            <span class="block font-bold text-rose-800 mb-1">Investigasi Akademik</span>
            <span class="text-xs text-gray-500">Akses langsung ke log materi, nilai, dan jadwal kelas fakultas.</span>
        </button>
    </div>
</div>