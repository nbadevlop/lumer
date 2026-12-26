<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Master Data Kelas</h2>
        @if(!$isFormOpen)
        <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm transition">
            + Tambah Kelas
        </button>
        @endif
    </div>

    @if($isFormOpen)
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 mb-6 transition-all">
        <form wire:submit.prevent="store">
            <!-- Ubah menjadi grid 2 kolom agar seimbang -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                
                <!-- Dropdown Prodi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Program Studi</label>
                    <select wire:model="prodi_id" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="">-- Pilih Prodi --</option>
                        @foreach($dataProdi as $prodi)
                            <option value="{{ $prodi->id }}">{{ $prodi->kode_prodi }} - {{ $prodi->nama_prodi }}</option>
                        @endforeach
                    </select>
                    @error('prodi_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Angkatan -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tahun Angkatan</label>
                    <input type="number" wire:model="angkatan" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 2023">
                    @error('angkatan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Nama Kelas -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Kelas</label>
                    <input type="text" wire:model="nama_kelas" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: A atau Reguler-A">
                    @error('nama_kelas') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Singkatan / Kode Kelas -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Singkatan / Kode Kelas</label>
                    <input type="text" wire:model="singkatan" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: TI-23-A">
                    @error('singkatan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

            </div>
            <div class="flex justify-end gap-3">
                <button type="button" wire:click="$set('isFormOpen', false)" class="bg-gray-100 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-200 font-medium">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm">Simpan Data</button>
            </div>
        </form>
    </div>
    @endif

    @if(!$isFormOpen)
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Kode Kelas</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Program Studi</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Angkatan</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Nama Kelas</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($dataKelas as $item)
                <tr class="hover:bg-gray-50 transition">
                    <!-- Tampilkan Singkatan -->
                    <td class="px-6 py-4 text-sm font-bold text-gray-900">
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ $item->singkatan }}</span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        {{ $item->prodi ? $item->prodi->nama_prodi : '-' }}
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-gray-900">{{ $item->angkatan }}</td>
                    <td class="px-6 py-4 text-sm font-semibold text-gray-700">{{ $item->nama_kelas }}</td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <button wire:click="edit({{ $item->id }})" class="text-blue-600 hover:text-blue-900 mr-4">Edit</button>
                        <button wire:click="delete({{ $item->id }})" onclick="confirm('Yakin ingin menghapus kelas ini?') || event.stopImmediatePropagation()" class="text-red-600 hover:text-red-900">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">Belum ada data master kelas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>