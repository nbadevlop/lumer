<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Data Dosen Pengajar</h2>
        @if(!$isFormOpen)
        <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm transition">
            + Tambah Dosen
        </button>
        @endif
    </div>

    <!-- Menampilkan pesan error transaksi jika ada -->
    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <!-- Area Form -->
    @if($isFormOpen)
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 mb-6 transition-all">
        <form wire:submit.prevent="store">
            
            <div class="mb-4 text-sm text-blue-600 font-bold uppercase border-b pb-2">Informasi Profil</div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">NIDN (Nomor Induk Dosen)</label>
                    <input type="text" wire:model="nidn" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Ketik NIDN">
                    @error('nidn') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Lengkap (Serta Gelar)</label>
                    <input type="text" wire:model="nama_dosen" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Dr. Budi Santoso, M.Kom">
                    @error('nama_dosen') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mb-4 text-sm text-blue-600 font-bold uppercase border-b pb-2">Informasi Akun Login</div>
            <div class="grid grid-cols-1 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email Kampus</label>
                    <input type="email" wire:model="email" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="dosen@luminar.ac.id">
                    @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    @if(!$dosen_id)
                        <p class="text-xs text-gray-500 mt-1">Password bawaan untuk dosen baru adalah: <strong class="text-red-600">dosen123</strong></p>
                    @endif
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" wire:click="$set('isFormOpen', false)" class="bg-gray-100 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-200 font-medium">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm">Simpan Data Dosen</button>
            </div>
        </form>
    </div>
    @endif

    <!-- Area Tabel -->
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
            <input type="text" wire:model.live.debounce.300ms="search" class="w-full border border-gray-300 rounded-md pl-9 pr-4 py-1.5 focus:ring-blue-500 focus:border-blue-500 text-sm shadow-sm" placeholder="Cari NIDN, Nama, atau Email...">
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
                        <div class="flex items-center justify-between">NIDN <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg></div>
                    </th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase cursor-pointer hover:bg-gray-100">
                        <div class="flex items-center justify-between">Nama Lengkap Dosen <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg></div>
                    </th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase cursor-pointer hover:bg-gray-100">
                        <div class="flex items-center justify-between">Akun Email <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path></svg></div>
                    </th>
                    <th class="px-5 py-3 text-right text-xs font-bold text-gray-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($dataDosen as $index => $item)
                <!-- Efek Striped -->
                <tr class="hover:bg-blue-50 transition even:bg-gray-50">
                    <td class="px-5 py-3 text-sm text-gray-600">{{ $dataDosen->firstItem() + $index }}</td>
                    <td class="px-5 py-3 text-sm text-gray-800 font-bold">{{ $item->nidn }}</td>
                    <td class="px-5 py-3 text-sm text-gray-800 font-medium">{{ $item->nama_dosen }}</td>
                    <td class="px-5 py-3 text-sm text-gray-600">{{ $item->user ? $item->user->email : 'Tanpa Akun' }}</td>
                    <td class="px-5 py-3 text-right text-sm font-medium">
                        <button wire:click="edit({{ $item->id }})" class="text-blue-600 hover:text-blue-900 mr-3">Edit</button>
                        <button wire:click="delete({{ $item->id }})" onclick="confirm('Yakin menghapus dosen beserta akun loginnya?') || event.stopImmediatePropagation()" class="text-red-600 hover:text-red-900">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-6 text-center text-sm text-gray-500">Data dosen tidak ditemukan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Footer DataTables -->
    <div class="bg-white border-x border-b border-gray-200 rounded-b-lg px-5 py-3">
        {{ $dataDosen->links() }}
    </div>
    @endif
    
</div>