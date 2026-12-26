<div>
    <!-- Header Informasi Mahasiswa Transfer -->
    <div class="bg-purple-50 rounded-xl shadow-sm border border-purple-200 p-6 mb-6 flex justify-between items-center">
        <div>
            <span class="bg-purple-600 text-white text-xs font-bold px-2.5 py-1 rounded uppercase tracking-wider">Jalur MATRA (Mahasiswa Transfer)</span>
            <h2 class="text-xl font-bold text-gray-800 mt-2">{{ $mahasiswa->nama_lengkap }}</h2>
            <p class="text-sm text-gray-600">NIM: <span class="font-bold">{{ $mahasiswa->nim }}</span> | Perguruan Tinggi Asal: <span class="font-bold">{{ $mahasiswa->kampus_asal ?? 'Universitas Asal' }}</span></p>
        </div>
        <div class="text-right">
            <span class="text-xs font-bold text-purple-700 uppercase block">Total SKS Diakui</span>
            <span class="text-3xl font-black text-purple-900">{{ $totalSksDiakui }} <span class="text-sm font-normal">SKS</span></span>
        </div>
    </div>

    <!-- Tabel Rekapitulasi Konversi Matra -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b flex justify-between items-center">
            <h3 class="font-bold text-gray-700 text-sm">Validasi Matrikulasi / Penyetaraan Nilai Kurikulum</h3>
            <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded border border-emerald-200">Data Terverifikasi Database</span>
        </div>
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100 text-gray-700 uppercase font-bold text-xs">
                <tr>
                    <th class="px-5 py-3 border-b w-16 text-center">No</th>
                    <th class="px-5 py-3 border-b">MK Asal (Transkrip Lama)</th>
                    <th class="px-5 py-3 border-b">Setara MK Kurikulum Lokal</th>
                    <th class="px-5 py-3 border-b text-center">SKS Diakui</th>
                    <th class="px-5 py-3 border-b text-center">Nilai Diakui</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($konversiList as $index => $item)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 text-center">{{ $index + 1 }}</td>
                    <td class="px-5 py-3 text-gray-800 font-medium">{{ $item->nama_mk_asal }} ({{ $item->kode_mk_asal ?? '-' }})</td>
                    <td class="px-5 py-3 font-bold text-blue-900">
                        {{ $item->mataKuliah->kode_mk ?? '' }} - {{ $item->matkul->nama_matkul ?? 'MK Tidak Ditemukan' }}
                    </td>
                    <td class="px-5 py-3 text-center font-bold">{{ $item->sks_diakui }}</td>
                    <td class="px-5 py-3 text-center font-bold text-emerald-600">{{ $item->nilai_huruf }} </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-8 text-center text-gray-400 font-medium italic">Belum ada rekaman konversi nilai matra untuk mahasiswa ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>