<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Master Data Mahasiswa</h2>
        @if(!$isFormOpen)
        <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm transition">
            + Tambah Mahasiswa
        </button>
        @endif
    </div>

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if($isFormOpen)
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 mb-6 transition-all">
        <form wire:submit.prevent="store">
            
            <!-- STATUS PENDAFTARAN (Desain Sesuai Gambar tra1.PNG) -->
            <div class="mb-4 text-sm text-blue-600 font-bold uppercase border-b pb-2">III. Status Pendaftaran</div>
            <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 mb-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <!-- Gunakan wire:model.live agar reaktif -->
                    <div class="md:col-span-3">
                        <label class="block text-sm font-medium text-gray-700">Jalur Masuk</label>
                        <select wire:model.live="jalur_masuk" class="mt-1 block w-full md:w-1/3 border border-gray-300 rounded-lg p-2.5 bg-white focus:ring-blue-500 focus:border-blue-500">
                            <option value="Reguler">Mahasiswa Baru (Reguler)</option>
                            <option value="Transfer">Mahasiswa Pindahan (Transfer)</option>
                        </select>
                    </div>

                    <!-- Input Semester Dinamis -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Masuk di Semester</label>
                        <input type="number" wire:model="semester_berjalan" {{ $jalur_masuk === 'Reguler' ? 'readonly' : '' }} 
                               class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500 {{ $jalur_masuk === 'Reguler' ? 'bg-gray-100 text-gray-500' : 'bg-white' }}">
                        @error('semester_berjalan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <!-- Muncul Khusus Transfer -->
                    @if($jalur_masuk === 'Transfer')
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Kampus Asal</label>
                            <input type="text" wire:model="kampus_asal" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Universitas Gadjah Mada">
                            @error('kampus_asal') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Prodi Asal</label>
                            <input type="text" wire:model="prodi_asal" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Contoh: Ilmu Komputer">
                            @error('prodi_asal') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div class="md:col-span-3 mt-2">
                            <p class="text-xs italic text-red-600 font-medium flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                                Penting: KRS untuk Mahasiswa Transfer akan terkunci otomatis sampai Admin Pusat mengisi Nilai Konversi.
                            </p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="mb-4 text-sm text-blue-600 font-bold uppercase border-b pb-2">Informasi Akademik</div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Dropdown Prodi -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Program Studi</label>
                    <select wire:model="prodi_id" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="">-- Pilih Prodi --</option>
                        @foreach($dataProdi as $prodi)
                            <option value="{{ $prodi->id }}">{{ $prodi->nama_prodi }} ({{ $prodi->jenjang }})</option>
                        @endforeach
                    </select>
                    @error('prodi_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Dropdown Perwalian -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kelas Perwalian (Dosen Wali)</label>
                    <select wire:model="perwalian_id" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500 bg-white">
                        <option value="">-- Pilih Kelas Perwalian --</option>
                        @foreach($dataPerwalian as $wali)
                            <option value="{{ $wali->id }}">
                                {{ $wali->kelas ? $wali->kelas->singkatan : 'Tanpa Kelas' }} 
                                
                            </option>
                        @endforeach
                    </select>
                    @error('perwalian_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700">NIM (Nomor Induk Mahasiswa)</label>
                    <input type="text" wire:model="nim" {{ $isEditMode ? 'readonly' : '' }} class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 {{ $isEditMode ? 'bg-gray-100' : '' }} focus:ring-blue-500 focus:border-blue-500" placeholder="Ketik NIM">
                    @error('nim') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    @if($isEditMode) <span class="text-xs text-gray-500">NIM tidak dapat diubah setelah didaftarkan.</span> @endif
                </div>
            </div>

            <div class="mb-4 text-sm text-blue-600 font-bold uppercase border-b pb-2">Informasi Profil & Akun</div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Lengkap Mahasiswa</label>
                    <input type="text" wire:model="nama_lengkap" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="Nama Sesuai Ijazah">
                    @error('nama_lengkap') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email Mahasiswa</label>
                    <input type="email" wire:model="email" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="mhs@luminar.ac.id">
                    @error('email') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    @if(!$isEditMode)
                        <p class="text-xs text-gray-500 mt-1">Password bawaan: <strong class="text-red-600">mhs123</strong></p>
                    @endif
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <button type="button" wire:click="$set('isFormOpen', false)" class="bg-gray-100 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-200 font-medium">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm">Simpan Data Mahasiswa</button>
            </div>
        </form>
    </div>
    @endif

@if(!$isFormOpen)
<div class="flex justify-end mb-4">
        <div class="relative w-full md:w-1/3">
            <!-- wire:model.live.debounce.300ms mencegah query database yang terlalu beruntun -->
            <input type="text" wire:model.live.debounce.300ms="search" class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-2.5 focus:ring-blue-500 focus:border-blue-500 text-sm shadow-sm" placeholder="Cari Nama atau NIM Mahasiswa...">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-100">
            <thead class="bg-white">
                <tr>
                    <th class="px-4 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">No</th>
                    <th class="px-4 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Mahasiswa</th>
                    <th class="px-4 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Data Akademik</th>
                    <th class="px-4 py-4 text-left text-[11px] font-bold text-gray-400 uppercase tracking-wider">Dosen Wali</th>
                    <th class="px-4 py-4 text-center text-[11px] font-bold text-gray-400 uppercase tracking-wider">Laporan</th>
                    <th class="px-4 py-4 text-center text-[11px] font-bold text-gray-400 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($dataMahasiswa as $index => $item)
                <tr class="hover:bg-gray-50 transition bg-white">
                    
                    <!-- 1. Nomor -->
                    <td class="px-4 py-6 text-sm text-gray-500 align-top text-center">{{ $dataMahasiswa->firstItem() + $index }}</td>
                    
                    <!-- 2. Profil Mahasiswa -->
                    <td class="px-4 py-6 align-top">
                        <div class="flex items-start space-x-3">
                            <!-- Avatar Inisial -->
                            <div class="flex-shrink-0 w-10 h-10 rounded-full {{ $index % 2 == 0 ? 'bg-orange-400' : 'bg-yellow-400' }} flex items-center justify-center text-white font-bold text-sm shadow-sm">
                                {{ strtoupper(substr($item->nama_lengkap, 0, 2)) }}
                            </div>
                            <div>
                                <div class="text-sm font-bold text-gray-900 leading-tight">{{ $item->nama_lengkap }}</div>
                                <div class="text-xs text-blue-600 font-bold mt-0.5">{{ $item->nim }}</div>
                                <div class="text-[11px] text-gray-500 flex items-center gap-1 mt-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    {{ $item->user ? $item->user->email : 'Email belum diset' }}
                                </div>
                                
                                <!-- Badge Mahasiswa Transfer -->
                                @if($item->jalur_masuk === 'Transfer')
                                    <div class="mt-2 space-y-1.5">
                                        <span class="inline-block bg-purple-100 text-purple-700 border border-purple-200 px-2 py-0.5 rounded text-[10px] font-bold">Mahasiswa Transfer</span>
                                        <br>
                                        @if($item->status_konversi === 'Belum')
                                            <span class="inline-flex items-center gap-1 bg-red-50 border border-red-200 text-red-600 px-2 py-0.5 rounded text-[10px] font-bold">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path></svg>
                                                KRS Terkunci
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 bg-green-50 border border-green-200 text-green-600 px-2 py-0.5 rounded text-[10px] font-bold">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                                                KRS Terbuka
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </td>
                    
                    <!-- 3. Data Akademik -->
                    <td class="px-4 py-6 align-top">
                        <div class="flex items-center gap-2 mb-1.5">
                            <span class="bg-blue-50 text-blue-700 border border-blue-200 px-1.5 py-0.5 rounded text-[10px] font-bold">{{ $item->prodi ? $item->prodi->jenjang : '-' }}</span>
                            <span class="text-sm font-bold text-gray-900">{{ $item->prodi ? $item->prodi->kode_prodi : '-' }}</span>
                        </div>
                        <div class="flex items-center gap-2 mb-3">
                            <span class="border border-yellow-400 text-yellow-600 px-1.5 py-0.5 rounded text-[11px] font-medium">Kelas {{ $item->perwalian && $item->perwalian->kelas ? $item->perwalian->kelas->nama_kelas : '-' }}</span>
                            <span class="text-[11px] font-bold text-gray-600">Angkatan {{ $item->perwalian && $item->perwalian->kelas ? $item->perwalian->kelas->angkatan : '-' }}</span>
                        </div>
                        <div class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">
                            {{ $item->prodi && $item->prodi->fakultas ? $item->prodi->fakultas->nama_fakultas : 'Tanpa Fakultas' }}
                        </div>
                    </td>
                    
                    <!-- 4. Dosen Wali -->
                    <td class="px-4 py-6 align-top">
                        @if($item->perwalian && $item->perwalian->dosenWali)
                        <div class="flex items-start space-x-2">
                            <div class="flex-shrink-0 w-8 h-8 rounded-full bg-teal-500 flex items-center justify-center text-white font-bold text-xs shadow-sm">
                                {{ strtoupper(substr($item->perwalian->dosenWali->nama_dosen, 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-xs font-bold text-gray-900 leading-tight">{{ $item->perwalian->dosenWali->nama_dosen }}</div>
                                <div class="text-[10px] text-gray-400 font-medium uppercase mt-0.5 tracking-wider">NIDN: {{ $item->perwalian->dosenWali->nidn }}</div>
                            </div>
                        </div>
                        @else
                            <span class="text-xs text-gray-400 font-medium">Belum ditugaskan</span>
                        @endif
                    </td>

                    <!-- 5. Laporan (Tombol Shortcut) -->
                    <td class="px-4 py-6 align-top">
                        <div class="flex flex-col items-center gap-2">
                            <button class="w-24 flex items-center justify-center gap-1.5 border border-blue-200 text-blue-600 bg-blue-50 px-2 py-1 rounded text-[10px] font-bold hover:bg-blue-100 transition">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg> Cek KRS
                            </button>
                            <button class="w-24 flex items-center justify-center gap-1.5 border border-green-200 text-green-600 bg-green-50 px-2 py-1 rounded text-[10px] font-bold hover:bg-green-100 transition">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg> Cek Absensi
                            </button>
                            <button class="w-24 flex items-center justify-center gap-1.5 border border-purple-200 text-purple-600 bg-purple-50 px-2 py-1 rounded text-[10px] font-bold hover:bg-purple-100 transition">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg> Transkrip
                            </button>
                        </div>
                    </td>

                    <!-- 6. Aksi (CRUD & Konversi) -->
                    <td class="px-4 py-6 align-top">
                        <div class="flex items-center justify-center gap-2">
                            <!-- Edit -->
                            <button wire:click="edit('{{ $item->nim }}')" class="p-1.5 border border-yellow-200 bg-yellow-50 text-yellow-600 rounded hover:bg-yellow-100 transition" title="Edit Data">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                            </button>
                            
                            <!-- Konversi (Hanya Muncul untuk Transfer) -->
                            @if($item->jalur_masuk === 'Transfer')
                            <button class="p-1.5 border border-purple-200 bg-purple-50 text-purple-600 rounded hover:bg-purple-100 transition" title="Input Nilai Konversi">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                            </button>
                            @endif
                            
                            <!-- Hapus -->
                            <button wire:click="delete('{{ $item->nim }}')" onclick="confirm('Hapus mahasiswa permanen?') || event.stopImmediatePropagation()" class="p-1.5 border border-red-200 bg-red-50 text-red-600 rounded hover:bg-red-100 transition" title="Hapus Mahasiswa">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500 font-medium bg-white">Belum ada data mahasiswa yang didaftarkan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
            {{ $dataMahasiswa->links() }}
        </div>
    </div>
    @endif
</div>