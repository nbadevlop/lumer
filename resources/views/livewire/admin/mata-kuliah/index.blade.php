<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Master Mata Kuliah</h2>
        @if(!$isFormOpen)
        <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm transition">
            + Tambah Mata Kuliah
        </button>
        @endif
    </div>

    <!-- Area Form -->
    @if($isFormOpen)
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 mb-6 transition-all">
        <form wire:submit.prevent="store">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Gunakan wire:model.live agar memicu update data Prasyarat -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Program Studi</label>
                    <select wire:model.live="prodi_id" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="">-- Pilih Prodi --</option>
                        @foreach($dataProdi as $prodi)
                            <option value="{{ $prodi->id }}">{{ $prodi->nama_prodi }}</option>
                        @endforeach
                    </select>
                    @error('prodi_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Kode Mata Kuliah</label>
                    <input type="text" wire:model="kode_matkul" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: TIF101">
                    @error('kode_matkul') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Mata Kuliah</label>
                    <input type="text" wire:model="nama_matkul" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Algoritma dan Pemrograman">
                    @error('nama_matkul') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Mata Kuliah Prasyarat (Opsional)</label>
                    <select wire:model="matkul_prasyarat_id" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500 bg-white" {{ !$prodi_id ? 'disabled' : '' }}>
                        <option value="">-- Tidak Ada Prasyarat --</option>
                        @foreach($dataPrasyarat as $prasyarat)
                            <option value="{{ $prasyarat->id }}">{{ $prasyarat->kode_matkul }} - {{ $prasyarat->nama_matkul }}</option>
                        @endforeach
                    </select>
                    @if(!$prodi_id) <p class="text-xs text-orange-500 mt-1">Pilih prodi terlebih dahulu untuk melihat daftar prasyarat.</p> @endif
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Bobot SKS</label>
                    <input type="number" wire:model="sks" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 3">
                    @error('sks') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Semester Paket</label>
                    <input type="number" wire:model="semester_paket" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: 1 (Untuk MK Semester 1)">
                    @error('semester_paket') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
            
            <div class="flex justify-end gap-3">
                <button type="button" wire:click="$set('isFormOpen', false)" class="bg-gray-100 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-200 font-medium">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm">Simpan</button>
            </div>
        </form>
    </div>
    @endif

    <!-- Area Tabel -->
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
            <input type="text" wire:model.live.debounce.300ms="search" class="w-full border border-gray-300 rounded-md pl-9 pr-4 py-1.5 focus:ring-blue-500 focus:border-blue-500 text-sm shadow-sm" placeholder="Cari Kode atau Nama...">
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
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase">Mata Kuliah</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase">Prodi & Semester</th>
                    <th class="px-5 py-3 text-right text-xs font-bold text-gray-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($dataMatkul as $index => $item)
                <tr class="hover:bg-blue-50 transition even:bg-gray-50">
                    <td class="px-5 py-4 text-sm text-gray-600 align-top">{{ $dataMatkul->firstItem() + $index }}</td>
                    <td class="px-5 py-4 align-top">
                        <div class="text-sm font-bold text-gray-900">{{ $item->kode_matkul }} - {{ $item->nama_matkul }}</div>
                        <div class="mt-1 flex items-center gap-2">
                            <span class="bg-blue-100 text-blue-800 px-2 py-0.5 rounded text-xs font-bold">{{ $item->sks }} SKS</span>
                            @if($item->prasyarat)
                                <span class="bg-orange-100 text-orange-800 px-2 py-0.5 rounded text-xs font-semibold flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                    Prasyarat: {{ $item->prasyarat->kode_matkul }}
                                </span>
                            @endif
                        </div>
                    </td>
                    <td class="px-5 py-4 align-top">
                        <div class="text-sm text-gray-800 font-medium">{{ $item->prodi ? $item->prodi->kode_prodi : '-' }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">Semester Paket: {{ $item->semester_paket }}</div>
                    </td>
                    <td class="px-5 py-4 text-right text-sm font-medium align-top">
                        <button wire:click="edit({{ $item->id }})" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                        <button wire:click="delete({{ $item->id }})" onclick="confirm('Yakin menghapus mata kuliah ini?') || event.stopImmediatePropagation()" class="text-red-600 hover:text-red-900">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-5 py-6 text-center text-sm text-gray-500">Belum ada data Mata Kuliah.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="bg-white border-x border-b border-gray-200 rounded-b-lg px-5 py-3">
        {{ $dataMatkul->links() }}
    </div>
    @endif
</div>