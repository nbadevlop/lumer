<div>
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Data Program Studi</h2>
        @if(!$isFormOpen)
        <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm transition">
            + Tambah Prodi
        </button>
        @endif
    </div>

    <!-- Area Form -->
    @if($isFormOpen)
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 mb-6 transition-all">
        <form wire:submit.prevent="store">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Dropdown Fakultas (Relasi) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Fakultas Induk</label>
                    <select wire:model="fakultas_id" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="">-- Pilih Fakultas --</option>
                        @foreach($dataFakultas as $fakultas)
                            <option value="{{ $fakultas->id }}">{{ $fakultas->nama_fakultas }}</option>
                        @endforeach
                    </select>
                    @error('fakultas_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Kode Prodi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kode Prodi</label>
                    <input type="text" wire:model="kode_prodi" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: TI">
                    @error('kode_prodi') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Nama Prodi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Program Studi</label>
                    <input type="text" wire:model="nama_prodi" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Teknik Informatika">
                    @error('nama_prodi') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Dropdown Jenjang -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Jenjang</label>
                    <select wire:model="jenjang" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="">-- Pilih Jenjang --</option>
                        <option value="D3">Diploma 3 (D3)</option>
                        <option value="D4">Diploma 4 (D4)</option>
                        <option value="S1">Strata 1 (S1)</option>
                        <option value="S2">Strata 2 (S2)</option>
                    </select>
                    @error('jenjang') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" wire:click="$set('isFormOpen', false)" class="bg-gray-100 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-200 font-medium">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm">Simpan Data</button>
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
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Prodi</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Fakultas</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Jenjang</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($dataProdi as $index => $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                        {{ $item->kode_prodi }} - {{ $item->nama_prodi }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        <!-- Menampilkan relasi nama fakultas dengan aman -->
                        {{ $item->fakultas ? $item->fakultas->nama_fakultas : 'Tanpa Fakultas' }}
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900"><span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded font-bold">{{ $item->jenjang }}</span></td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <button wire:click="edit({{ $item->id }})" class="text-blue-600 hover:text-blue-900 mr-4">Edit</button>
                        <button wire:click="delete({{ $item->id }})" onclick="confirm('Yakin ingin menghapus data ini?') || event.stopImmediatePropagation()" class="text-red-600 hover:text-red-900">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-500">Belum ada data program studi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>