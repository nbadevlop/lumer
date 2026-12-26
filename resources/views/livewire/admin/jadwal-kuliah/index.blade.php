<div>
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Master Penjadwalan Kuliah</h2>
        @if(!$isFormOpen)
        <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm transition">
            + Buat Jadwal Baru
        </button>
        @endif
    </div>

    @if (session()->has('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded shadow-sm mb-6 flex items-start gap-3">
            <svg class="w-6 h-6 text-red-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <div>
                <h3 class="font-bold">Gagal Menyimpan Jadwal</h3>
                <p class="text-sm">{{ session('error') }}</p>
            </div>
        </div>
    @endif

@if($isFormOpen)
    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 mb-6 transition-all">
        <form wire:submit.prevent="store">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <!-- Info Periode Aktif Otomatis (Tanpa Dropdown) -->
                <div class="md:col-span-3 mb-2 border-b pb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Periode Akademik Aktif</label>
                    <div class="bg-blue-50 border border-blue-200 text-blue-800 p-3 rounded-lg font-bold text-sm shadow-sm inline-flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        @if($periodeAktif)
                            {{ $periodeAktif->nama_tahun }} ({{ $periodeAktif->kode_tahun }})
                        @else
                            <span class="text-red-500">Belum ada periode aktif! Harap aktifkan di menu Tahun Akademik.</span>
                        @endif
                    </div>
                    @error('periode_akademik_id') <span class="block text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Dropdown Prodi -->
                <div class="md:col-span-1">
                    <label class="block text-sm font-medium text-gray-700">Program Studi (Jurusan)</label>
                    <select wire:model.live="prodi_id" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 bg-white focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Jurusan --</option>
                        @foreach($dataProdi as $prodi)
                            <option value="{{ $prodi->id }}">{{ $prodi->nama_prodi }}</option>
                        @endforeach
                    </select>
                    @error('prodi_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Dropdown Kelas (Muncul jika prodi dipilih) -->
                <div class="md:col-span-1">
                    <label class="block text-sm font-medium text-gray-700">Pilih Kelas</label>
                    <select wire:model="kelas_id" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 bg-white focus:ring-blue-500 focus:border-blue-500" {{ !$prodi_id ? 'disabled' : '' }}>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($dataKelas as $kelas)
                            <option value="{{ $kelas->id }}">{{ $kelas->singkatan }} </option>
                        @endforeach
                    </select>
                    @error('kelas_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Dropdown Mata Kuliah (Muncul jika prodi dipilih) -->
                <div class="md:col-span-1">
                    <label class="block text-sm font-medium text-gray-700">Mata Kuliah</label>
                    <select wire:model="matkul_id" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 bg-white focus:ring-blue-500 focus:border-blue-500" {{ !$prodi_id ? 'disabled' : '' }}>
                        <option value="">-- Pilih Mata Kuliah --</option>
                        @foreach($dataMatkul as $matkul)
                        <option value="{{ $matkul->id }}">
                                {{ $matkul->nama_matkul }} (Smt {{ $matkul->semester_paket }} - {{ $matkul->sks }} SKS)
                            </option>
                        @endforeach
                    </select>
                    @error('matkul_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Dosen dan Ruang -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700">Dosen Pengajar</label>
                    <select wire:model="dosen_pengajar_id" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 bg-white focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Dosen --</option>
                        @foreach($dataDosen as $dosen)
                            <option value="{{ $dosen->id }}">{{ $dosen->nama_dosen }}</option>
                        @endforeach
                    </select>
                    @error('dosen_pengajar_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div class="md:col-span-1">
                    <label class="block text-sm font-medium text-gray-700">Ruang Kelas</label>
                    <select wire:model="ruang_id" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 bg-white focus:ring-blue-500 focus:border-blue-500">
                        <option value="">-- Pilih Ruang --</option>
                        @foreach($dataRuang as $ruang)
                            <option value="{{ $ruang->id }}">{{ $ruang->kode_ruang }} (Max: {{ $ruang->kapasitas_kursi }})</option>
                        @endforeach
                    </select>
                    @error('ruang_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>

                <!-- Waktu Pelaksanaan -->
                <div class="md:col-span-3 grid grid-cols-1 md:grid-cols-4 gap-6 p-4 bg-blue-50 rounded-lg border border-blue-100">
                    <div>
                        <label class="block text-sm font-bold text-blue-800">Hari</label>
                        <select wire:model="hari" class="mt-1 block w-full border border-blue-200 rounded-lg p-2.5 bg-white focus:ring-blue-500 focus:border-blue-500">
                            <option value="">-- Pilih Hari --</option>
                            <option value="Senin">Senin</option><option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option><option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option><option value="Sabtu">Sabtu</option>
                        </select>
                        @error('hari') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-blue-800">Jam Mulai</label>
                        <input type="time" wire:model="jam_mulai" class="mt-1 block w-full border border-blue-200 rounded-lg p-2.5 bg-white focus:ring-blue-500 focus:border-blue-500">
                        @error('jam_mulai') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-blue-800">Jam Selesai</label>
                        <input type="time" wire:model="jam_selesai" class="mt-1 block w-full border border-blue-200 rounded-lg p-2.5 bg-white focus:ring-blue-500 focus:border-blue-500">
                        @error('jam_selesai') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-blue-800">Kuota Kelas</label>
                        <input type="number" wire:model="kuota_kelas" class="mt-1 block w-full border border-blue-200 rounded-lg p-2.5 bg-white focus:ring-blue-500 focus:border-blue-500" placeholder="Max kursi">
                        @error('kuota_kelas') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            
            <div class="flex justify-end gap-3">
                <button type="button" wire:click="$set('isFormOpen', false)" class="bg-gray-100 text-gray-700 px-5 py-2 rounded-lg hover:bg-gray-200 font-medium">Batal</button>
                <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-bold shadow-sm">Simpan Jadwal</button>
            </div>
        </form>
    </div>
    @endif

    <!-- Area Tabel Utama -->
    @if(!$isFormOpen)
    <div class="flex flex-col md:flex-row justify-between items-center mb-4 gap-4">
        <div class="flex items-center text-sm text-gray-600">
            <span>Show</span>
            <select wire:model.live="perPage" class="mx-2 border border-gray-300 rounded-md py-1.5 px-3 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white shadow-sm">
                <option value="10">10</option><option value="25">25</option><option value="50">50</option>
            </select>
            <span>entries</span>
        </div>
        <div class="relative w-full md:w-64">
            <input type="text" wire:model.live.debounce.300ms="search" class="w-full border border-gray-300 rounded-md pl-9 pr-4 py-1.5 focus:ring-blue-500 focus:border-blue-500 text-sm shadow-sm" placeholder="Cari Kelas, Matkul...">
            <div class="absolute inset-y-0 left-0 pl-2.5 flex items-center pointer-events-none">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>
    </div>

    <div class="bg-white shadow-sm border border-gray-200 rounded-t-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase">Waktu & Ruang</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase">Jurusan & Kelas</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-600 uppercase">Mata Kuliah & Dosen</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-gray-600 uppercase">Kuota</th>
                    <th class="px-5 py-3 text-right text-xs font-bold text-gray-600 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($dataJadwal as $item)
                <tr class="hover:bg-blue-50 transition even:bg-gray-50">
                    <td class="px-5 py-4 align-top">
                        <div class="text-sm font-bold text-gray-900">{{ $item->hari }}</div>
                        <div class="text-xs text-blue-600 font-bold mb-1">{{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}</div>
                        <div class="text-[11px] bg-gray-200 text-gray-700 px-2 py-0.5 rounded inline-block">{{ $item->ruang ? $item->ruang->kode_ruang : '-' }}</div>
                    </td>
                    <td class="px-5 py-4 align-top">
                        <div class="text-sm font-bold text-blue-800">{{ $item->prodi ? $item->prodi->nama_prodi : '-' }} {{ $item->prodi ? $item->prodi->jenjang : '-' }}</div>
                        <div class="text-xs text-gray-700 mt-1 font-semibold border border-gray-300 px-1.5 py-0.5 inline-block rounded">Kelas: {{ $item->kelas ? $item->kelas->singkatan : '-' }}</div>
                    </td>
                    <td class="px-5 py-4 align-top">
                        <div class="text-sm font-bold text-gray-900">{{ $item->matkul ? $item->matkul->nama_matkul : '-' }}</div>
                        <div class="text-xs text-gray-600 mt-1 flex items-center gap-1">
                            <svg class="w-3 h-3 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                            {{ $item->dosenPengajar ? $item->dosenPengajar->nama_dosen : '-' }}
                        </div>
                    </td>
                    <td class="px-5 py-4 text-center align-top">
                        <span class="text-sm font-bold text-green-700 bg-green-100 px-2 py-1 rounded border border-green-200">{{ $item->kuota_kelas }}</span>
                    </td>
                    <td class="px-5 py-4 text-right text-sm font-medium align-top">
                        <button wire:click="edit({{ $item->id }})" class="text-blue-600 hover:text-blue-900 mr-2">Edit</button>
                        <button wire:click="delete({{ $item->id }})" onclick="confirm('Hapus jadwal ini?') || event.stopImmediatePropagation()" class="text-red-600 hover:text-red-900">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-6 text-center text-sm text-gray-500">Belum ada Jadwal Kuliah di periode ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="bg-white border-x border-b border-gray-200 rounded-b-lg px-5 py-3">
        {{ $dataJadwal->links() }}
    </div>
    @endif
</div>