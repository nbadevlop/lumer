<div>
    <!-- Header Informasi Mahasiswa & Ringkasan IP -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6 flex justify-between items-center">
        <div>
            <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-1 rounded uppercase">Audit KHS (Read-Only)</span>
            <h2 class="text-xl font-bold text-gray-800 mt-2">{{ $mahasiswa->nama_lengkap }}</h2>
            <p class="text-sm text-gray-500">NIM: <span class="font-bold">{{ $mahasiswa->nim }}</span> | IPK Kumulatif: <span class="font-bold text-blue-600">{{ number_format($ipk, 2) }}</span></p>
        </div>
        <div>
            <label class="text-xs font-bold text-gray-600 block mb-1">Pilih Semester</label>
            <select wire:model.live="semester" class="text-sm border-gray-300 rounded-lg px-3 py-1.5 focus:ring-emerald-500">
              @forelse($daftarSemester as $sem)
                    <option value="{{ $sem }}">Semester {{ $sem }}</option>
                @empty
                    <option value="">Belum Ada Data</option>
                @endforelse
            </select>
        </div>
    </div>

    <!-- Ringkasan Indikator KHS (Berdasarkan Database) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-emerald-50 border border-emerald-200 p-4 rounded-xl">
            <p class="text-xs font-bold text-emerald-700 uppercase">Indeks Prestasi Semester (IPS)</p>
            <h4 class="text-2xl font-black text-emerald-900 mt-1">{{ number_format($ips, 2) }}</h4>
        </div>
        <div class="bg-blue-50 border border-blue-200 p-4 rounded-xl">
            <p class="text-xs font-bold text-blue-700 uppercase">SKS Semester Ini</p>
            <h4 class="text-2xl font-black text-blue-900 mt-1">{{ $totalSksSemester }} <span class="text-sm font-normal">SKS</span></h4>
        </div>
        <div class="bg-purple-50 border border-purple-200 p-4 rounded-xl">
            <p class="text-xs font-bold text-purple-700 uppercase">Total SKS Transkrip</p>
            <h4 class="text-2xl font-black text-purple-900 mt-1">{{ $totalSksKumulatif }} <span class="text-sm font-normal">SKS</span></h4>
        </div>
    </div>

    <!-- Tabel Hasil Studi -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100 text-gray-700 uppercase font-bold text-xs">
                <tr>
                    <th class="px-5 py-3 border-b w-16 text-center">No</th>
                    <th class="px-5 py-3 border-b">Kode MK</th>
                    <th class="px-5 py-3 border-b">Nama Mata Kuliah</th>
                    <th class="px-5 py-3 border-b text-center">SKS</th>
                    <th class="px-5 py-3 border-b text-center">Nilai Huruf</th>
                    <th class="px-5 py-3 border-b text-center">Bobot</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <!-- Gunakan ->details sesuai dengan relasi model Krs -->
                @if($khsSemester && $khsSemester->details->count() > 0)
                    @foreach($khsSemester->details as $index => $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-center">{{ $index + 1 }}</td>
                        <!-- Pemanggilan lewat relasi jadwal -> matkul -->
                        <td class="px-5 py-3 font-bold text-gray-800">{{ $item->jadwal->matkul->kode_matkul ?? '-' }}</td>
                        <td class="px-5 py-3">{{ $item->jadwal->matkul->nama_matkul ?? '-' }}</td>
                        <td class="px-5 py-3 text-center">{{ $item->jadwal->matkul->sks ?? 0 }}</td>
                        
                        <!-- Sesuaikan nama kolom nilai dan bobot di tabel krs_khs_detail Anda -->
                        <td class="px-5 py-3 text-center font-bold text-emerald-600">{{ $item->nilai_huruf ?? 'N/A' }}</td>
                        <td class="px-5 py-3 text-center font-semibold">{{ number_format($item->bobot_nilai ?? 0, 2) }}</td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-gray-400 font-medium italic">Data KHS belum diterbitkan atau belum ada nilai terinput pada semester ini.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>