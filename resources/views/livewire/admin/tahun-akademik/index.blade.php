<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Master Tahun Akademik</h2>
        @if(!$isFormOpen)
        <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm transition">
            + Tambah Periode Baru
        </button>
        @endif
    </div>

    <!-- Area Form -->
    @if($isFormOpen)
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 mb-6 transition-all">
        <form wire:submit.prevent="store">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kode Tahun</label>
                    <input type="text" wire:model="kode_tahun" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 20261">
                    <p class="text-xs text-gray-500 mt-1">*Format: 4 digit tahun + 1 untuk Ganjil / 2 untuk Genap</p>
                    @error('kode_tahun') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Tahun Akademik</label>
                    <input type="text" wire:model="nama_tahun" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Ganjil 2026/2027">
                    @error('nama_tahun') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                
                <div class="md:col-span-2">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" wire:model="is_aktif" class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                        <span class="ml-3 text-sm font-medium text-gray-700">Jadikan Periode Berjalan (Aktif)</span>
                    </label>
                    <p class="text-xs text-red-500 mt-1">Mengaktifkan periode ini akan secara otomatis menonaktifkan periode lainnya.</p>
                </div>
            </div>
            
            <div class="flex justify-end gap-3">
                <button type="button" wire:click="$set('isFormOpen', false)" class="bg-gray-100 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-200 font-medium">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm">Simpan</button>
            </div>
        </form>
    </div>
    @endif

    <!-- Area Tabel (Gaya DataTables) -->
    @if(!$isFormOpen)
    <div class="flex flex-col md:flex-row justify-between items-center mb-4 gap-4">
        <div class="flex items-center text-sm text-gray-600">
            <span>Show</span>
            <select wire:model.live="perPage" class="mx-2 border border-gray-300 rounded-md py-1.5 px-3 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white shadow-sm">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
            </select>
            <span>entries</span>
        </div>
        <div class="relative w-full md:w-64">
            <input type="text" wire:model.live.debounce.300ms="search" class="w-full border border-gray-300 rounded-md pl-9 pr-4 py-1.5 focus:ring-blue-500 focus:border-blue-500 text-sm shadow-sm" placeholder="Search...">
            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>
    </div>

    <div class="bg-white shadow-sm border border-gray-200 rounded-t-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase w-16">No</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase">Kode Tahun</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase">Nama Periode</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-gray-600 uppercase">Status</th>
                    <th class="px-5 py-3 text-right text-xs font-bold text-gray-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($dataTahun as $index => $item)
                <tr class="hover:bg-blue-50 transition even:bg-gray-50">
                    <td class="px-5 py-3 text-sm text-gray-600">{{ $dataTahun->firstItem() + $index }}</td>
                    <td class="px-5 py-3 text-sm text-gray-800 font-bold">{{ $item->kode_tahun }}</td>
                    <td class="px-5 py-3 text-sm text-gray-800 font-medium">{{ $item->nama_tahun }}</td>
                    <td class="px-5 py-3 text-center">
                        @if($item->is_aktif)
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold border border-green-200">Aktif</span>
                        @else
                            <button wire:click="setAktif({{ $item->id }})" class="bg-gray-100 text-gray-500 hover:bg-green-50 hover:text-green-600 hover:border-green-300 px-3 py-1 rounded-full text-xs font-medium border border-gray-200 transition" title="Klik untuk mengaktifkan periode ini">
                                Non-Aktif
                            </button>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-right text-sm font-medium">
                        <button wire:click="edit({{ $item->id }})" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                        <button wire:click="delete({{ $item->id }})" onclick="confirm('Yakin menghapus?') || event.stopImmediatePropagation()" class="text-red-600 hover:text-red-900">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-6 text-center text-sm text-gray-500">Data Tahun Akademik belum ada.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="bg-white border-x border-b border-gray-200 rounded-b-lg px-5 py-3">
        {{ $dataTahun->links() }}
    </div>
    @endif
</div>