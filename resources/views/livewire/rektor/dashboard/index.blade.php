<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Dashboard Eksekutif (Rektor)</h2>
    </div>

    @if (session()->has('success')) <div class="bg-green-100 text-green-700 p-3 rounded mb-4 font-bold border border-green-300">{{ session('success') }}</div> @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Identitas Dosen/Rektor -->
        <div class="bg-blue-900 text-white rounded-xl shadow-sm p-6">
            <h3 class="text-sm font-bold text-blue-300 uppercase tracking-wider mb-4">Profil Pejabat Aktif</h3>
            <p class="text-3xl font-black">{{ $jabatan->dosen->nama_dosen }}</p>
            <p class="mt-2 text-blue-200">NIDN: {{ $jabatan->dosen->nidn }}</p>
            <p class="text-blue-200">Telepon: {{ $jabatan->dosen->no_hp }}</p>
            <span class="inline-block mt-4 bg-yellow-400 text-blue-900 px-3 py-1 rounded-full text-xs font-bold uppercase">Menjabat Sejak: {{ $jabatan->created_at->format('d M Y') }}</span>
        </div>

        <!-- Form Upload TTD -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="font-bold text-gray-800 mb-4">Pengaturan Tanda Tangan Digital (KTM)</h3>
            <form wire:submit.prevent="simpanTtd">
                <label class="block text-sm font-medium text-gray-700 mb-2">Unggah Tanda Tangan (Wajib PNG Transparan, Maks 1MB)</label>
                <input type="file" wire:model="ttd" class="block w-full border border-gray-300 rounded-lg p-2 mb-2">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold shadow hover:bg-blue-700 mb-4">Simpan TTD</button>
            </form>
            
            <div class="p-4 bg-gray-50 border border-dashed border-gray-300 rounded-lg text-center">
                <p class="text-xs text-gray-500 font-bold mb-2">Preview Tanda Tangan Saat Ini:</p>
                @if($jabatan->ttd_path)
                    <img src="{{ Storage::url($jabatan->ttd_path) }}" class="h-20 mx-auto drop-shadow-md">
                @else
                    <span class="text-red-500 text-sm font-bold">Belum ada tanda tangan. KTM tidak bisa dicetak.</span>
                @endif
            </div>
        </div>
    </div>
</div>