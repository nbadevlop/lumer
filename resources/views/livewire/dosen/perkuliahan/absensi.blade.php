<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Form Presensi Mahasiswa</h2>
            <p class="text-gray-500 text-sm mt-1">Pertemuan Ke-{{ $pertemuan->pertemuan_ke }} | {{ $pertemuan->jadwal->matkul->nama_matkul }} (Kelas {{ $pertemuan->jadwal->kelas->singkatan }})</p>
        </div>
        <a href="/dosen/perkuliahan" wire:navigate class="text-gray-500 hover:text-gray-800 font-bold flex items-center gap-2 bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm transition">
            Kembali
        </a>
    </div>

    @if (session()->has('success')) <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 font-bold border border-green-300">{{ session('success') }}</div> @endif
    @if (session()->has('error')) <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4 font-bold border border-red-300">{{ session('error') }}</div> @endif

    <!-- Informasi Status Sesi -->
    @if($pertemuan->status_absen === 'Divalidasi')
        <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6 flex items-center gap-3">
            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
            <div>
                <p class="font-bold text-red-800">Sesi Telah Terkunci (Divalidasi)</p>
                <p class="text-xs text-red-600">Anda tidak dapat lagi mengubah data absensi pada pertemuan ini.</p>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">No</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">NIM / Nama Mahasiswa</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-gray-500 uppercase">Status Kehadiran</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($mahasiswaList as $index => $mhs)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-3 text-sm font-bold text-gray-500">{{ $index + 1 }}</td>
                    <td class="px-5 py-3">
                        <div class="font-bold text-gray-900">{{ $mhs->nama_lengkap }}</div>
                        <div class="text-xs text-gray-500">{{ $mhs->nim }}</div>
                    <!-- Logika Memunculkan Link Suket -->
                        @if(isset($fileSuketList[$mhs->nim]) && $fileSuketList[$mhs->nim])
                            <a href="{{ Storage::url($fileSuketList[$mhs->nim]) }}" target="_blank" class="inline-flex items-center gap-1 mt-2 text-[10px] font-bold text-blue-700 bg-blue-50 border border-blue-200 px-2 py-1 rounded hover:bg-blue-100 transition">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                Lihat Lampiran Surat (Bukti)
                            </a>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-center">
                        <div class="inline-flex gap-2 bg-gray-100 p-1 rounded-lg border border-gray-200">
                            <!-- Hadir -->
                            <label class="cursor-pointer">
                                <input type="radio" wire:model="kehadiran.{{ $mhs->nim }}" value="H" class="peer sr-only" {{ $pertemuan->status_absen === 'Divalidasi' ? 'disabled' : '' }}>
                                <div class="px-3 py-1 rounded text-xs font-bold peer-checked:bg-green-500 peer-checked:text-white text-gray-500 transition">Hadir</div>
                            </label>
                            <!-- Izin -->
                            <label class="cursor-pointer">
                                <input type="radio" wire:model="kehadiran.{{ $mhs->nim }}" value="I" class="peer sr-only" {{ $pertemuan->status_absen === 'Divalidasi' ? 'disabled' : '' }}>
                                <div class="px-3 py-1 rounded text-xs font-bold peer-checked:bg-yellow-500 peer-checked:text-white text-gray-500 transition">Izin</div>
                            </label>
                            <!-- Sakit -->
                            <label class="cursor-pointer">
                                <input type="radio" wire:model="kehadiran.{{ $mhs->nim }}" value="S" class="peer sr-only" {{ $pertemuan->status_absen === 'Divalidasi' ? 'disabled' : '' }}>
                                <div class="px-3 py-1 rounded text-xs font-bold peer-checked:bg-blue-500 peer-checked:text-white text-gray-500 transition">Sakit</div>
                            </label>
                            <!-- Alpa -->
                            <label class="cursor-pointer">
                                <input type="radio" wire:model="kehadiran.{{ $mhs->nim }}" value="A" class="peer sr-only" {{ $pertemuan->status_absen === 'Divalidasi' ? 'disabled' : '' }}>
                                <div class="px-3 py-1 rounded text-xs font-bold peer-checked:bg-red-500 peer-checked:text-white text-gray-500 transition">Alpa</div>
                            </label>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-5 py-8 text-center text-sm text-gray-500">Belum ada mahasiswa yang KRS-nya di-ACC untuk kelas ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Panel Eksekusi (Hanya muncul jika belum divalidasi) -->
    @if($pertemuan->status_absen !== 'Divalidasi' && count($mahasiswaList) > 0)
    <div class="flex justify-end gap-3">
        <button wire:click="simpanDraft" class="bg-white border border-blue-600 text-blue-700 px-5 py-2.5 rounded-lg font-bold shadow-sm hover:bg-blue-50 transition">
            Simpan Draft Saja
        </button>
        <button wire:click="tutupSesi" onclick="return confirm('Yakin ingin menutup sesi? Data absensi akan Divalidasi secara permanen dan tidak bisa dirubah lagi.')" class="bg-red-600 text-white px-5 py-2.5 rounded-lg font-bold shadow-sm hover:bg-red-700 transition">
            Tutup Sesi & Validasi Absen
        </button>
    </div>
    @endif
</div>