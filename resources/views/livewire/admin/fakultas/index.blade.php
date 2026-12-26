<div>
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Data Fakultas</h2>
        @if(!$isFormOpen)
        <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm transition">
            + Tambah Fakultas
        </button>
        @endif
    </div>

    <!-- Area Form (Muncul jika isFormOpen = true) -->
    @if($isFormOpen)
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 mb-6 transition-all">
        <form wire:submit.prevent="store">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kode Fakultas</label>
                    <input type="text" wire:model="kode_fakultas" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: FT">
                    @error('kode_fakultas') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Fakultas</label>
                    <input type="text" wire:model="nama_fakultas" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Fakultas Teknik">
                    @error('nama_fakultas') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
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
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Kode</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Nama Fakultas</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($dataFakultas as $index => $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $item->kode_fakultas }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $item->nama_fakultas }}</td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <button wire:click="edit({{ $item->id }})" class="text-blue-600 hover:text-blue-900 mr-4">Edit</button>
                        <button wire:click="delete({{ $item->id }})" onclick="confirm('Yakin ingin menghapus data ini?') || event.stopImmediatePropagation()" class="text-red-600 hover:text-red-900">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-sm text-gray-500">Belum ada data fakultas yang ditambahkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>