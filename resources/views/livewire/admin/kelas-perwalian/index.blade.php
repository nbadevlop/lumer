<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Penugasan Dosen Wali</h2>
        @if(!$isFormOpen)
        <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm transition">
            + Tugaskan Dosen Wali
        </button>
        @endif
    </div>

    @if($isFormOpen)
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 mb-6 transition-all">
        <form wire:submit.prevent="store">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                
                <!-- Dropdown Master Kelas -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Pilih Kelas</label>
                    <select wire:model="kelas_id" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="">-- Pilih Kode Kelas --</option>
                        @foreach($dataKelas as $kelas)
                            <option value="{{ $kelas->id }}">{{ $kelas->singkatan }} ({{ $kelas->angkatan }})</option>
                        @endforeach
                    </select>
                    @error('kelas_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Dropdown Dosen Wali -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Pilih Dosen Wali</label>
                    <select wire:model="dosen_wali_id" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="">-- Pilih Dosen Wali --</option>
                        @foreach($dataDosen as $dosen)
                            <option value="{{ $dosen->id }}">{{ $dosen->nama_dosen }}</option>
                        @endforeach
                    </select>
                    @error('dosen_wali_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

            </div>
            <div class="flex justify-end gap-3">
                <button type="button" wire:click="$set('isFormOpen', false)" class="bg-gray-100 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-200 font-medium">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm">Simpan Penugasan</button>
            </div>
        </form>
    </div>
    @endif

@if(!$isFormOpen)
    <!-- Panel Kendali DataTables -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-4 gap-4">
        <!-- Bagian Kiri: Show Entries -->
        <div class="flex items-center text-sm text-gray-600">
            <span>Show</span>
            <select wire:model.live="perPage" class="mx-2 border border-gray-300 rounded-md py-1.5 px-3 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white shadow-sm">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
            <span>entries</span>
        </div>

        <!-- Bagian Kanan: Search -->
        <div class="relative w-full md:w-64">
            <input type="text" wire:model.live.debounce.300ms="search" class="w-full border border-gray-300 rounded-md pl-9 pr-4 py-1.5 focus:ring-blue-500 focus:border-blue-500 text-sm shadow-sm" placeholder="Search...">
            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Area Tabel Utama -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-t-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase w-16 cursor-pointer hover:bg-gray-100">
                        <div class="flex items-center justify-between">No <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg></div>
                    </th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase cursor-pointer hover:bg-gray-100">
                        <div class="flex items-center justify-between">Kode Kelas <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg></div>
                    </th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase cursor-pointer hover:bg-gray-100">
                        <div class="flex items-center justify-between">Dosen Wali <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg></div>
                    </th>
                    <th class="px-5 py-3 text-right text-xs font-bold text-gray-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($dataPerwalian as $index => $item)
                <!-- Tambahkan efek baris belang (striped) menggunakan even:bg-gray-50 -->
                <tr class="hover:bg-blue-50 transition even:bg-gray-50">
                    <td class="px-5 py-3 text-sm text-gray-600">{{ $dataPerwalian->firstItem() + $index }}</td>
                    <td class="px-5 py-3 text-sm text-gray-800 font-medium">{{ $item->kelas ? $item->kelas->singkatan : '-' }}</td>
                    <td class="px-5 py-3 text-sm text-gray-600">{{ $item->dosenWali ? $item->dosenWali->nama_dosen : '-' }}</td>
                    <td class="px-5 py-3 text-right text-sm font-medium">
                        <button wire:click="edit({{ $item->id }})" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                        <button wire:click="delete({{ $item->id }})" onclick="confirm('Hapus?') || event.stopImmediatePropagation()" class="text-red-600 hover:text-red-900">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-5 py-6 text-center text-sm text-gray-500">Data tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Footer DataTables (Showing Text & Pagination Links) -->
    <div class="bg-white border-x border-b border-gray-200 rounded-b-lg px-5 py-3">
        {{ $dataPerwalian->links() }}
    </div>
    @endif
</div>