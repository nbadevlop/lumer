<div>
    @if (session()->has('success')) <div class="bg-green-100 text-green-700 p-3 rounded mb-4 font-bold border border-green-300">{{ session('success') }}</div> @endif

    @if(!$jadwalAktif)
    <!-- FASE 1: KATALOG KELAS -->
    <div class="mb-6"><h2 class="text-2xl font-bold text-gray-800">Katalog Kelas & Jurnal Perkuliahan</h2></div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($jadwalMengajar as $jadwal)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md transition">
            <div class="flex justify-between items-start mb-3">
                <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2 py-1 rounded">{{ $jadwal->hari }}</span>
                <span class="bg-gray-100 text-gray-600 text-xs font-bold px-2 py-1 rounded">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</span>
            </div>
            <h3 class="font-bold text-lg text-gray-900 leading-tight">{{ $jadwal->matkul->nama_matkul }}</h3>
            <p class="text-sm text-gray-500 mt-1">SKS: {{ $jadwal->matkul->sks }} | Kelas: {{ $jadwal->kelas->singkatan }}</p>
            <p class="text-xs text-gray-500 font-bold mt-1">Rg. {{ $jadwal->ruang->nama_ruang }}</p>
            <hr class="my-4 border-gray-100">
            <!-- Tambahkan Grid Flex untuk 2 Tombol -->
            <div class="flex gap-2">
                <button wire:click="bukaJadwal({{ $jadwal->id }})" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg text-sm shadow transition">
                    Jurnal & Absen
                </button>
                
                <!-- Pintu Masuk ke Input Nilai -->
                <a href="/dosen/penilaian/input/{{ $jadwal->id }}" wire:navigate class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-center font-bold py-2 rounded-lg text-sm shadow transition">
                    Input Nilai
                </a>
            </div>
            
        </div>
        @empty
        <div class="col-span-3 bg-gray-50 p-8 text-center rounded-xl border border-dashed border-gray-300">
            <p class="text-gray-500">Anda tidak memiliki jadwal mengajar pada semester aktif ini.</p>
        </div>
        @endforelse
    </div>

    @else
    <!-- FASE 2: DETAIL JURNAL (PERTEMUAN 1-16) -->
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ $jadwalAktif->matkul->nama_matkul }}</h2>
            <p class="text-gray-500 text-sm">Kelas {{ $jadwalAktif->kelas->singkatan }} | Rg. {{ $jadwalAktif->ruang->nama_ruang }} | {{ $jadwalAktif->hari }}, {{ \Carbon\Carbon::parse($jadwalAktif->jam_mulai)->format('H:i') }}</p>
        </div>
        <button wire:click="tutupJadwal" class="text-gray-500 hover:text-gray-800 font-bold flex items-center gap-1 bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
            Kembali
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-8">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-blue-900">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-white uppercase w-20">Sesi</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-white uppercase">Materi Pembahasan & Dokumen</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-white uppercase w-32">Status</th>
                    <th class="px-5 py-3 text-right text-xs font-bold text-white uppercase w-48">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @for($i = 1; $i <= 16; $i++)
                @php $sesi = $pertemuanList->get($i); @endphp
                <tr class="hover:bg-gray-50 {{ $sesi ? '' : 'bg-gray-50/50' }}">
                    <td class="px-5 py-4 align-top">
                        <span class="font-black text-xl text-gray-400">#{{ $i }}</span>
                    </td>
                    <td class="px-5 py-4 align-top">
                        @if($sesi)
                            <div class="font-bold text-gray-900 text-sm mb-1">{{ $sesi->materi_pembahasan }}</div>
                            <div class="text-xs text-gray-500 mb-2">Dilaksanakan pada: {{ \Carbon\Carbon::parse($sesi->tanggal_pertemuan)->format('d M Y') }}</div>
                            
                            <!-- Daftar Dokumen Materi -->
                            @if($sesi->materi->count() > 0)
                                <div class="mt-2 space-y-1">
                                    @foreach($sesi->materi as $materi)
                                        <a href="{{ Storage::url($materi->file_path) }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold bg-blue-50 text-blue-700 px-2 py-1 rounded border border-blue-200 hover:bg-blue-100 transition">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                            {{ $materi->judul_materi }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Form Inline Upload Materi -->
                            @if($formUploadId == $sesi->id)
                                <div class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                                    <form wire:submit.prevent="simpanMateri" class="flex gap-2 items-start">
                                        <div class="flex-1 space-y-2">
                                            <input type="text" wire:model="judul_materi" placeholder="Judul Materi (Misal: Slide Bab 1)" class="w-full text-sm border-gray-300 rounded p-1.5">
                                            <input type="file" wire:model="file_materi" class="w-full text-xs border border-gray-300 bg-white rounded p-1">
                                            @error('file_materi') <span class="text-red-500 text-[10px]">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="flex flex-col gap-1">
                                            <button type="submit" class="bg-blue-600 text-white px-3 py-1.5 rounded text-xs font-bold">Upload</button>
                                            <button type="button" wire:click="$set('formUploadId', null)" class="bg-gray-300 text-gray-700 px-3 py-1.5 rounded text-xs font-bold">Batal</button>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        @else
                            <!-- Form Inline Buka Sesi -->
                            @if($formPertemuanKe == $i)
                                <div class="p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                    <form wire:submit.prevent="simpanSesi" class="space-y-2">
                                        <input type="date" wire:model="tanggal_pertemuan" class="block w-full text-sm border-gray-300 rounded p-1.5">
                                        <textarea wire:model="materi_pembahasan" placeholder="Materi yang akan dibahas..." rows="2" class="block w-full text-sm border-gray-300 rounded p-1.5"></textarea>
                                        <div class="flex gap-2 justify-end">
                                            <button type="button" wire:click="$set('formPertemuanKe', null)" class="bg-gray-300 text-gray-700 px-3 py-1 rounded text-xs font-bold">Batal</button>
                                            <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded text-xs font-bold">Buka & Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            @else
                                <span class="text-xs text-gray-400 italic">Sesi belum dibuka.</span>
                            @endif
                        @endif
                    </td>
                    <td class="px-5 py-4 align-top text-center">
                        @if($sesi)
                            <span class="px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider 
                                {{ $sesi->status_absen == 'Dibuka' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                                {{ $sesi->status_absen }}
                            </span>
                        @else
                            -
                        @endif
                    </td>
                    <td class="px-5 py-4 align-top text-right space-y-1">
    @if(!$sesi && $formPertemuanKe != $i)
        <button wire:click="toggleFormSesi({{ $i }})" class="w-full bg-white border border-blue-300 text-blue-700 hover:bg-blue-50 px-3 py-1.5 rounded text-xs font-bold transition">Buka Sesi</button>
    
    @elseif($sesi)
        
        <!-- JIKA SESI MASIH DIBUKA -->
        @if($sesi->status_absen == 'Dibuka')
            <button wire:click="toggleFormUpload({{ $sesi->id }})" class="w-full bg-white border border-gray-300 text-gray-700 hover:bg-gray-100 px-3 py-1.5 rounded text-xs font-bold transition mb-1">Unggah Materi</button>
            <a href="/dosen/perkuliahan/absensi/{{ $sesi->id }}" wire:navigate class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center px-3 py-1.5 rounded text-xs font-bold transition mb-1">Isi Absensi</a>
            <button wire:click="tutupSesi({{ $sesi->id }})" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1.5 rounded text-xs font-bold transition">Tutup Sesi</button>
        
        <!-- JIKA SESI DITUTUP (TUNGGU VALIDASI) -->
        @elseif($sesi->status_absen == 'Ditutup')
            <a href="/dosen/perkuliahan/absensi/{{ $sesi->id }}" wire:navigate class="block w-full bg-gray-600 hover:bg-gray-700 text-white text-center px-3 py-1.5 rounded text-xs font-bold transition mb-1">Cek Absensi</a>
            <button wire:click="validasiSesi({{ $sesi->id }})" onclick="return confirm('Yakin validasi absensi? Data tidak bisa diubah lagi setelah ini.')" class="w-full bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded text-xs font-bold transition">Validasi Absensi</button>
        
        <!-- JIKA SESI DIVALIDASI (TERKUNCI) -->
        @elseif($sesi->status_absen == 'Divalidasi')
            <a href="/dosen/perkuliahan/absensi/{{ $sesi->id }}" wire:navigate class="block w-full bg-gray-100 border border-gray-200 text-gray-500 text-center px-3 py-1.5 rounded text-xs font-bold hover:bg-gray-200 transition">Lihat Absen Terkunci</a>
        @endif

    @endif
</td>
                </tr>
                @endfor
            </tbody>
        </table>
    </div>
    @endif
</div>