<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Form Input Nilai Akhir</h2>
            <p class="text-gray-500 text-sm mt-1">{{ $jadwal->matkul->nama_matkul }} (Kelas {{ $jadwal->kelas->singkatan }})</p>
        </div>
        <!-- Tambahkan rute fallback yang sesuai dengan sistem Anda -->
        <a href="/dosen/dashboard" wire:navigate class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg font-bold shadow-sm transition">Kembali</a>
    </div>

    @if (session()->has('success')) <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 font-bold border border-green-300">{{ session('success') }}</div> @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-blue-900">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-white uppercase">No</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-white uppercase">NIM / Nama Mahasiswa</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-white uppercase w-32">Nilai Angka</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-white uppercase w-24">Huruf</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-white uppercase w-24">Bobot</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($mahasiswaList as $index => $mhs)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 text-sm font-bold text-gray-500">{{ $index + 1 }}</td>
                    <td class="px-5 py-3">
                        <div class="font-bold text-gray-900">{{ $mhs->krs->mahasiswa->nama_lengkap }}</div>
                        <div class="text-xs text-gray-500">{{ $mhs->krs->mahasiswa->nim }}</div>
                    </td>
                   <td class="px-5 py-3 text-center">
                        <input type="number" step="0.01" min="0" max="100" 
                               wire:model.live.debounce.500ms="nilai.{{ $mhs->id }}.angka" 
                               {{ $isLocked ? 'disabled' : '' }}
                               class="w-full text-center border rounded font-bold focus:ring-blue-500 
                               {{ $isLocked ? 'bg-gray-100 text-gray-500 border-gray-300 cursor-not-allowed' : 'bg-white border-blue-300 text-blue-900' }}">
                    </td>
                    <td class="px-5 py-3 text-center">
                        <span class="text-xl font-black {{ $nilai[$mhs->id]['huruf'] === 'E' || $nilai[$mhs->id]['huruf'] === '-' ? 'text-red-600' : 'text-emerald-600' }}">
                            {{ $nilai[$mhs->id]['huruf'] }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-center font-bold text-gray-700">
                        {{ $nilai[$mhs->id]['bobot'] }}
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-5 py-8 text-center text-gray-500">Belum ada mahasiswa terdaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

   @if(count($mahasiswaList) > 0)
    <div class="flex justify-end">
        @if($isLocked)
            <button disabled class="bg-gray-400 text-white px-6 py-3 rounded-xl font-bold shadow-sm cursor-not-allowed flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                Sudah Divalidasi
            </button>
        @else
            <button wire:click="simpanPermanen" onclick="return confirm('Yakin ingin memvalidasi nilai? Setelah disimpan, nilai tidak dapat diubah lagi.')" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-bold shadow-sm transition">
                Validasi & Simpan Nilai
            </button>
        @endif
    </div>
    @endif
</div>