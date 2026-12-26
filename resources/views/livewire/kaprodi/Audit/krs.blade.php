<div>
    <!-- Header Informasi Mahasiswa -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6 flex justify-between items-center">
        <div>
            <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2.5 py-1 rounded uppercase">Audit KRS Dinamis</span>
            <h2 class="text-xl font-bold text-gray-800 mt-2">{{ $mahasiswa->nama_lengkap }}</h2>
            <p class="text-sm text-gray-500">NIM: <span class="font-bold">{{ $mahasiswa->nim }}</span> | Prodi: {{ $mahasiswa->prodi->nama_prodi ?? '-' }}</p>
            <p>
    Kelas: 
    <span class="font-bold">
        {{ $mahasiswa->perwalian->kelas->singkatan ?? '-' }}
    </span>
</p>
        </div>
        <div>
            <label class="text-xs font-bold text-gray-600 block mb-1">Pilih Semester</label>
            <select wire:model.live="semester" class="text-sm border-gray-300 rounded-lg px-3 py-1.5 focus:ring-blue-500">
                @forelse($daftarSemester as $sem)
                    <option value="{{ $sem }}">Semester {{ $sem }}</option>
                @empty
                    <option value="">Belum Ada Data</option>
                @endforelse
            </select>
        </div>
    </div>

    <!-- Tabel Rencana Studi -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b flex justify-between items-center">
            <h3 class="font-bold text-gray-700 text-sm">Mata Kuliah Diambil - Semester {{ $semester }}</h3>
            @if($krsData)
                <span class="text-xs font-bold px-2.5 py-1 rounded {{ $krsData->status === 'Disetujui' ? 'bg-emerald-100 text-emerald-800' : 'bg-yellow-100 text-yellow-800' }}">
                    Status: {{ $krsData->status_approval ?? 'Menunggu Persetujuan' }}
                </span>
            @else
                <span class="text-xs font-bold bg-red-100 text-red-800 px-2.5 py-1 rounded">KRS Belum Diisi</span>
            @endif
        </div>
        
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100 text-gray-700 uppercase font-bold text-xs">
                <tr>
                    <th class="px-5 py-3 border-b w-16 text-center">No</th>
                    <th class="px-5 py-3 border-b">Kode MK</th>
                    <th class="px-5 py-3 border-b">Nama Mata Kuliah</th>
                    <th class="px-5 py-3 border-b text-center">SKS</th>
                    <th class="px-5 py-3 border-b text-center">Ruang</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @if($krsData && $krsData->details->count() > 0)
                    @foreach($krsData->details as $index => $detail)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-center">{{ $index + 1 }}</td>
                        <td class="px-5 py-3 font-bold text-blue-900">{{ $detail->jadwal->matkul->kode_matkul ?? '-' }}</td>
                        <td class="px-5 py-3">{{ $detail->jadwal->matkul->nama_matkul ?? '-' }}</td>
                        <td class="px-5 py-3 text-center font-semibold">{{ $detail->jadwal->matkul->sks ?? $detail->jadwal->matkul->sks ?? 0 }}</td>
                        <td class="px-5 py-3 text-center font-bold">{{ $detail->jadwal->ruang->kode_ruang ?? 'A' }}</td>
                    </tr>
                    @endforeach
                    <tr class="bg-gray-50 font-bold">
                        <td colspan="3" class="px-5 py-3 text-right">Total SKS Diambil:</td>
<td class="px-5 py-3 text-center text-blue-700">{{ $krsData->details->sum('jadwal.matkul.sks') }}</td>                        <td></td>
                    </tr>
                @else
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-gray-400 font-medium italic">Tidak ada lembar KRS yang ditemukan pada semester ini.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>