<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Data Gedung Kampus</h2>
        @if(!$isFormOpen)
        <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-bold transition">
            + Tambah Gedung
        </button>
        @endif
    </div>

    <!-- Form Area -->
    @if($isFormOpen)
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 mb-6 transition-all">
        <form wire:submit.prevent="store">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kode Gedung</label>
                    <input type="text" wire:model="kode_gedung" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: GKA">
                    @error('kode_gedung') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Gedung</label>
                    <input type="text" wire:model="nama_gedung" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Gedung Kuliah A">
                    @error('nama_gedung') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" wire:click="$set('isFormOpen', false)" class="bg-gray-100 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-200 font-medium">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-bold">Simpan</button>
            </div>
        </form>
    </div>
    @endif

    <!-- Table Area -->
    @if(!$isFormOpen)
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Kode</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Nama Gedung</th>
                    <th class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($dataGedung as $index => $item)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $index + 1 }}</td>
                    <td class="px-6 py-4 text-sm font-semibold text-gray-900">{{ $item->kode_gedung }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $item->nama_gedung }}</td>
                    <td class="px-6 py-4 text-right text-sm font-medium">
                        <button wire:click="edit({{ $item->id }})" class="text-blue-600 hover:text-blue-900 mr-4">Edit</button>
                        <button wire:click="delete({{ $item->id }})" onclick="confirm('Yakin hapus data ini?') || event.stopImmediatePropagation()" class="text-red-600 hover:text-red-900">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada data gedung.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>