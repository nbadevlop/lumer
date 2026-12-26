<div>
    <div class="mb-6"><h2 class="text-2xl font-bold text-gray-800">Manajemen Rektorat</h2></div>
    @if (session()->has('success')) <div class="bg-green-100 text-green-700 p-3 rounded mb-4 font-bold border border-green-300">{{ session('success') }}</div> @endif
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <!-- Status Rektor Saat Ini -->
        <div class="bg-blue-900 text-white rounded-xl shadow-sm p-6 border border-blue-800">
            <h3 class="font-bold text-blue-200 uppercase tracking-widest text-xs mb-4">Pejabat Rektor Aktif</h3>
            @if($rektorAktif)
                <p class="text-2xl font-black">{{ $rektorAktif->dosen->nama_dosen }}</p>
                <p class="text-sm text-blue-300 mt-1">NIDN: {{ $rektorAktif->dosen->nidn }}</p>
                <div class="mt-4 bg-blue-800 p-3 rounded-lg border border-blue-700">
                    <p class="text-xs text-blue-200">Email Login Eksekutif:</p>
                    <p class="font-bold">{{ $rektorAktif->userJabatan->email ?? 'Belum ada email' }}</p>
                </div>
            @else
                <p class="text-red-400 font-bold">Belum ada Rektor yang ditetapkan.</p>
            @endif
        </div>

        <!-- Form Penetapan Baru -->
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
            <h3 class="font-bold text-gray-800 mb-4">Ganti / Tetapkan Rektor Baru</h3>
            <form wire:submit.prevent="tetapkanRektor">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Pilih Dosen</label>
                    <select wire:model="dosen_id" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5">
                        <option value="">-- Pilih Dosen --</option>
                        @foreach($dataDosen as $dosen) <option value="{{ $dosen->id }}">{{ $dosen->nama_dosen }}</option> @endforeach
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Buat Email Akun Rektor</label>
                    <input type="email" wire:model="email_jabatan" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5" placeholder="rektor@kampus.ac.id">
                    <p class="text-xs text-gray-500 mt-1">Sistem otomatis membuatkan sandi: rektor123</p>
                </div>
                <button type="submit" onclick="return confirm('Rektor lama akan dilengserkan & akun jabatannya dihapus. Lanjutkan?')" class="w-full bg-blue-600 text-white px-5 py-2.5 rounded-lg font-bold hover:bg-blue-700">Tetapkan Rektor Baru</button>
            </form>
        </div>
    </div>
</div>