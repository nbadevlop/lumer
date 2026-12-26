<div>
    @if (session()->has('success')) <div class="bg-green-100 text-green-700 p-3 rounded mb-4 font-bold border border-green-300">{{ session('success') }}</div> @endif
    @if (session()->has('error')) <div class="bg-red-100 text-red-700 p-3 rounded mb-4 font-bold border border-red-300">{{ session('error') }}</div> @endif

    @if(!$jadwalDetail)
    <!-- FASE 1: DAFTAR JADWAL (HANYA MUNCUL JIKA KRS ACC) -->
    <div class="mb-6"><h2 class="text-2xl font-bold text-gray-800">Jadwal Perkuliahan Mahasiswa</h2></div>

    @if(!$krsAktif)
        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-6 rounded-r-lg flex items-center gap-4">
            <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <div>
                <h3 class="font-bold text-yellow-800">Jadwal Belum Tersedia</h3>
                <p class="text-sm text-yellow-700 mt-1">Jadwal Anda akan muncul secara otomatis di sini apabila KRS Anda telah <b>Disetujui (ACC)</b> oleh Dosen Wali pada semester aktif ini.</p>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($jadwalMahasiswa as $dtl)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md transition">
                <div class="flex justify-between items-start mb-3">
                    <span class="bg-blue-100 text-blue-800 text-xs font-bold px-2 py-1 rounded">{{ $dtl->jadwal->hari }}</span>
                    <span class="bg-gray-100 text-gray-600 text-xs font-bold px-2 py-1 rounded">{{ \Carbon\Carbon::parse($dtl->jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($dtl->jadwal->jam_selesai)->format('H:i') }}</span>
                </div>
                <h3 class="font-bold text-lg text-gray-900 leading-tight">{{ $dtl->jadwal->matkul->nama_matkul }}</h3>
                <!-- Nama Dosen Pengajar -->
                <p class="text-sm text-blue-700 font-bold mt-1.5 flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    {{ $dtl->jadwal->dosenPengajar->nama_dosen ?? 'Dosen Belum Ditentukan' }}
                </p>
                <p class="text-sm text-gray-500 mt-1">SKS: {{ $dtl->jadwal->matkul->sks }} | Kelas: {{ $dtl->jadwal->kelas->singkatan }}</p>
                <p class="text-xs text-gray-500 font-bold mt-1">Rg. {{ $dtl->jadwal->ruang->kode_ruang }}</p>
                <hr class="my-4 border-gray-100">
                <button wire:click="bukaDetail({{ $dtl->jadwal_kuliah_id }})" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 rounded-lg text-sm shadow transition">Masuk Kelas & Absensi</button>
            </div>
            @endforeach
        </div>
    @endif

    @else
    <!-- FASE 2: DETAIL SESI & PRESENSI MANDIRI (SESI 1-16) -->
    <div class="mb-4 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">{{ $jadwalDetail->jadwal->matkul->nama_matkul }}</h2>
            <p class="text-gray-500 text-sm">Dosen: {{ $jadwalDetail->jadwal->dosenPengajar->nama_dosen }} | Kelas {{ $jadwalDetail->jadwal->kelas->singkatan }}</p>
        </div>
        <button wire:click="tutupDetail" class="text-gray-500 hover:text-gray-800 font-bold flex items-center gap-1 bg-white px-4 py-2 rounded-lg border border-gray-200 shadow-sm">
            Kembali
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-8">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-blue-900">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-white uppercase w-16">Sesi</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-white uppercase">Materi Pembahasan</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-white uppercase w-32">Status Kelas</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-white uppercase w-48">Kehadiran Saya</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @for($i = 1; $i <= 16; $i++)
                @php 
                    $sesi = $pertemuanList->get($i); 
                    $absenSaya = $sesi ? $absensiList->get($sesi->id) : null;
                @endphp
                <tr class="hover:bg-gray-50 {{ $sesi ? '' : 'bg-gray-50/50' }}">
                    <td class="px-5 py-4 align-top">
                        <span class="font-black text-xl text-gray-400">#{{ $i }}</span>
                    </td>
                    <td class="px-5 py-4 align-top">
                        @if($sesi)
                            <div class="font-bold text-gray-900 text-sm mb-1">{{ $sesi->materi_pembahasan }}</div>
                            <div class="text-xs text-gray-500 mb-2">Tanggal: {{ \Carbon\Carbon::parse($sesi->tanggal_pertemuan)->format('d M Y') }}</div>
                            
                            @if($sesi->materi->count() > 0)
                                <div class="mt-2 space-y-1">
                                    @foreach($sesi->materi as $materi)
                                        <a href="{{ Storage::url($materi->file_path) }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold bg-blue-50 text-blue-700 px-2 py-1 rounded border border-blue-200 hover:bg-blue-100 transition">
                                            Unduh Dokumen: {{ $materi->judul_materi }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <span class="text-xs text-gray-400 italic">Belum dibuka oleh dosen.</span>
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
                   <td class="px-5 py-4 align-top text-center w-56">
                        @if($sesi)
                            @if($absenSaya)
                                <!-- Sudah Absen -->
                                <div class="inline-block px-4 py-2 rounded-lg font-bold text-sm w-full
                                    {{ $absenSaya->status_kehadiran == 'H' ? 'bg-green-500 text-white' : 
                                      ($absenSaya->status_kehadiran == 'I' ? 'bg-yellow-500 text-white' : 
                                      ($absenSaya->status_kehadiran == 'S' ? 'bg-blue-500 text-white' : 'bg-red-500 text-white')) }}">
                                    @if($absenSaya->status_kehadiran == 'H') HADIR
                                    @elseif($absenSaya->status_kehadiran == 'I') IZIN
                                    @elseif($absenSaya->status_kehadiran == 'S') SAKIT
                                    @else ALPA @endif
                                </div>
                                @if($absenSaya->file_suket)
                                    <a href="{{ Storage::url($absenSaya->file_suket) }}" target="_blank" class="block mt-2 text-xs font-bold text-blue-600 underline hover:text-blue-800 transition">Lihat Bukti Suket</a>
                                @endif
                            @else
                                <!-- Belum Absen -->
                                @if($sesi->status_absen === 'Dibuka')
                                    
                                    @if($formAbsenSesiId === $sesi->id)
                                        <!-- Form Presensi Aktif -->
                                        <form wire:submit.prevent="simpanAbsen" class="bg-blue-50 p-3 rounded-lg border border-blue-200 text-left shadow-inner">
                                            <label class="text-[10px] font-bold text-blue-800 uppercase tracking-wide">Pilih Status</label>
                                            <select wire:model.live="statusKehadiran" class="w-full mt-1 mb-2 text-xs border border-blue-300 rounded p-1.5 focus:ring-blue-500">
                                                <option value="H">Hadir di Kelas</option>
                                                <option value="I">Izin</option>
                                                <option value="S">Sakit</option>
                                            </select>

                                            <!-- Field Suket Otomatis Muncul jika Izin/Sakit -->
                                            @if(in_array($statusKehadiran, ['I', 'S']))
                                                <label class="text-[10px] font-bold text-blue-800 uppercase tracking-wide">Upload Surat (PDF/IMG)</label>
                                                <input type="file" wire:model="fileSuket" class="w-full mt-1 mb-2 text-[10px] bg-white border border-gray-300 rounded p-1">
                                                <div wire:loading wire:target="fileSuket" class="text-[10px] text-blue-600 mb-1 font-bold">Mengunggah...</div>
                                                @error('fileSuket') <span class="text-red-600 text-[10px] font-bold block mb-2">{{ $message }}</span> @enderror
                                            @endif

                                            <div class="flex gap-2 mt-2">
                                                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-xs py-1.5 rounded font-bold transition">Simpan</button>
                                                <button type="button" wire:click="batalAbsen" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white text-xs py-1.5 rounded font-bold transition">Batal</button>
                                            </div>
                                        </form>
                                    @else
                                        <!-- Tombol Pemicu -->
                                        <button wire:click="bukaFormAbsen({{ $sesi->id }})" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded-lg text-xs font-bold transition shadow-sm">
                                            Isi Presensi
                                        </button>
                                    @endif

                                @else
                                    <span class="text-xs text-red-500 font-bold bg-red-50 border border-red-200 px-3 py-1.5 rounded-lg block">Terlewat / Ditutup</span>
                                @endif
                            @endif
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @endfor
            </tbody>
        </table>
    </div>
    @endif
</div>