<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Data Ruang Kuliah</h2>
        @if(!$isFormOpen)
        <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm transition">
            + Tambah Ruangan
        </button>
        @endif
    </div>

    <!-- Area Form -->
    @if($isFormOpen)
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 mb-6 transition-all">
        <form wire:submit.prevent="store">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Pilih Gedung</label>
                    <select wire:model="gedung_id" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="">-- Pilih Gedung Induk --</option>
                        @foreach($dataGedung as $gedung)
                            <option value="{{ $gedung->id }}">{{ $gedung->nama_gedung }}</option>
                        @endforeach
                    </select>
                    @error('gedung_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Kode Ruangan</label>
                    <input type="text" wire:model="kode_ruang" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: R-101">
                    @error('kode_ruang') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Nama Ruangan</label>
                    <input type="text" wire:model="nama_ruang" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Lab Komputer A">
                    @error('nama_ruang') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Inputan Baru: Lantai -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Lantai Ke-</label>
                    <input type="number" wire:model="lantai" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 1, 2, atau 3">
                    @error('lantai') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Kapasitas (Jumlah Kursi)</label>
                    <input type="number" wire:model="kapasitas_kursi" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 40">
                    @error('kapasitas') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" wire:click="$set('isFormOpen', false)" class="bg-gray-100 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-200 font-medium">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm">Simpan Ruangan</button>
            </div>
        </form>
    </div>
    @endif

    <!-- Area Tabel -->
    @if(!$isFormOpen)
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Ruangan</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Lokasi</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Kapasitas</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($dataRuang as $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                        {{ $item->kode_ruang }} - {{ $item->nama_ruang }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        <!-- Menampilkan nama gedung dan Lantainya -->
                        {{ $item->gedung ? $item->gedung->nama_gedung : '-' }} 
                        <span class="text-blue-600 font-bold">(Lantai {{ $item->lantai }})</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded font-bold">{{ $item->kapasitas_kursi }} Kursi</span>
                    </td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <button wire:click="edit({{ $item->id }})" class="text-blue-600 hover:text-blue-900 mr-4">Edit</button>
                        <button wire:click="delete({{ $item->id }})" onclick="confirm('Yakin ingin menghapus?') || event.stopImmediatePropagation()" class="text-red-600 hover:text-red-900">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">Belum ada data ruang kuliah.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>