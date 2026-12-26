<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Kartu Rencana Studi (KRS)</h2>
        <p class="text-gray-500 mt-1">Pilih mata kuliah yang akan Anda ikuti pada semester ini.</p>
    </div>

    @if(!$periodeAktif)
        <div class="bg-red-50 text-red-700 p-4 rounded-lg font-bold border border-red-200">Tidak ada periode akademik yang aktif. Pengisian KRS ditutup.</div>
    @elseif($mahasiswa->jalur_masuk === 'Transfer' && $mahasiswa->status_konversi === 'Belum')
        <div class="bg-red-50 text-red-700 p-4 rounded-lg font-bold border border-red-200">Akses KRS Dikunci karena nilai konversi transfer Anda belum diselesaikan oleh BAAK.</div>
    @else

        <!-- Pesan Notifikasi -->
        @if (session()->has('error'))
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4 font-bold text-sm border border-red-300">{{ session('error') }}</div>
        @endif
        @if (session()->has('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4 font-bold text-sm border border-green-300">{{ session('success') }}</div>
        @endif

        <!-- HEADER INFO & STATUS KRS -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            
            <!-- Kolom 1: Status & Tombol Pengajuan -->
            <div>
                <p class="text-sm text-gray-500 font-bold uppercase mb-1">Status Pengajuan KRS</p>
                
                @if($krs->status_approval === 'Pending' && is_null($krs->tgl_pengajuan))
                    <!-- STATE 1: DRAFT (Belum Diajukan) -->
                    <span class="inline-block mt-1 bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-sm font-bold border border-gray-300">Draft (Belum Diajukan)</span>
                    <button wire:click="ajukanKrs" class="mt-2 block bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded-lg text-sm font-bold shadow transition">Ajukan KRS Sekarang</button>
                
                @elseif($krs->status_approval === 'Pending' && !is_null($krs->tgl_pengajuan))
                    <!-- STATE 2: MENUNGGU VERIFIKASI -->
                    <span class="inline-block mt-1 bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-bold border border-blue-300 flex items-center gap-2">
                        <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Menunggu Verifikasi
                    </span>
                    <p class="text-xs text-gray-500 mt-1">Diajukan: {{ \Carbon\Carbon::parse($krs->tgl_pengajuan)->format('d M Y H:i') }}</p>
                
                @elseif($krs->status_approval === 'Ditolak')
                    <!-- STATE 3: DITOLAK / REVISI -->
                    <span class="inline-block mt-1 bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-bold border border-red-300">Ditolak / Perlu Revisi</span>
                    <button wire:click="ajukanKrs" class="mt-2 block bg-red-600 hover:bg-red-700 text-white px-4 py-1.5 rounded-lg text-sm font-bold shadow transition">Ajukan Ulang KRS</button>
                    <p class="text-xs text-red-600 mt-1 font-bold">Catatan: {{ $krs->catatan_revisi }}</p>
                
                @elseif($krs->status_approval === 'Disetujui')
                    <!-- STATE 4: DISETUJUI (BISA CETAK) -->
                    <span class="inline-block mt-1 bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-bold border border-green-300">Telah Disetujui (ACC)</span>
                    <button class="mt-2 block bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-1.5 rounded-lg text-sm font-bold shadow transition flex items-center gap-1">
                    <a href="/mhs/krs/cetak/{{ $krs->id }}" wire:navigate class="mt-2 block w-max bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-1.5 rounded-lg text-sm font-bold shadow transition flex items-center gap-1">    
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        Cetak KRS
                    </a>
                    </button>
                @endif
            </div>

            <!-- Kolom 2: Informasi Semester -->
            <div class="text-left md:text-center md:border-x border-gray-100 md:px-8">
                <p class="text-sm text-gray-500 font-bold uppercase">Semester Saat Ini</p>
                <div class="mt-1">
                    <span class="text-3xl font-black text-gray-800">{{ $krs->semester_ke }}</span>
                </div>
            </div>
            
            <!-- Kolom 3: Total SKS -->
            <div class="text-left md:text-right">
                <p class="text-sm text-gray-500 font-bold uppercase">Total SKS Diambil</p>
                <p class="text-3xl font-black {{ $totalSks > $maxSks ? 'text-red-600' : 'text-blue-700' }}">{{ $totalSks }} <span class="text-base text-gray-400 font-medium">/ {{ $maxSks }} SKS</span></p>
            </div>
        </div>

        <!-- SECTION 1: KRS SAYA (Keranjang) -->
        <div class="bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden mb-8">
            <div class="bg-blue-900 px-5 py-3">
                <h3 class="text-white font-bold tracking-wide">Mata Kuliah Yang Diambil (KRS Saya)</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Waktu</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Mata Kuliah</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-gray-500 uppercase">SKS</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-gray-500 uppercase">Ruang</th>
                            <th class="px-5 py-3 text-right text-xs font-bold text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($jadwalDiambil as $detail)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 align-top">
                                <div class="font-bold text-gray-900 text-sm">{{ $detail->jadwal->hari }}</div>
                                <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($detail->jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($detail->jadwal->jam_selesai)->format('H:i') }}</div>
                            </td>
                            <td class="px-5 py-3 align-top">
                                <div class="font-bold text-gray-900 text-sm">{{ $detail->jadwal->matkul->kode_matkul }} - {{ $detail->jadwal->matkul->nama_matkul }}</div>
                                <div class="text-xs text-gray-600 mt-0.5">Dosen: {{ $detail->jadwal->dosenPengajar->nama_dosen }}</div>
                            </td>
                            <td class="px-5 py-3 text-center font-bold text-blue-700 align-top">{{ $detail->jadwal->matkul->sks }}</td>
                            <td class="px-5 py-3 text-center text-xs text-gray-600 font-medium align-top">{{ $detail->jadwal->ruang->nama_ruang }}</td>
                            <td class="px-5 py-3 text-right align-top">
                                <!-- KUNCI TOMBOL BATAL JIKA SEDANG DIPROSES/DISETUJUI -->
                                @if(($krs->status_approval === 'Pending' && is_null($krs->tgl_pengajuan)) || $krs->status_approval === 'Ditolak')
                                    <button wire:click="hapusJadwal({{ $detail->id }})" class="text-red-600 hover:text-red-900 text-xs font-bold border border-red-200 bg-red-50 px-2 py-1 rounded transition">Batal</button>
                                @else
                                    <span class="text-xs text-gray-400 italic font-medium">Terkunci</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-5 py-6 text-center text-sm text-gray-500">Anda belum memilih mata kuliah apa pun.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- SECTION 2: KATALOG JADWAL TERSEDIA -->
        <!-- HANYA MUNCUL JIKA STATUS MASIH DRAFT ATAU DITOLAK -->
        @if(($krs->status_approval === 'Pending' && is_null($krs->tgl_pengajuan)) || $krs->status_approval === 'Ditolak')
        <div class="bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden">
            <div class="bg-gray-100 px-5 py-3 border-b border-gray-200">
                <h3 class="text-gray-800 font-bold tracking-wide">Daftar Jadwal Ditawarkan (Prodi {{ $mahasiswa->prodi->nama_prodi }})</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-white">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Mata Kuliah & Kelas</th>
                            <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Waktu & Ruang</th>
                            <th class="px-5 py-3 text-center text-xs font-bold text-gray-500 uppercase">Sisa Kuota</th>
                            <th class="px-5 py-3 text-right text-xs font-bold text-gray-500 uppercase">Pilih</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($jadwalTersedia as $jadwal)
                        @php
                            $terisi = \App\Models\KrsKhsDetail::where('jadwal_kuliah_id', $jadwal->id)->count();
                            $isPenuh = $terisi >= $jadwal->kuota_kelas;
                        @endphp
                        <tr class="hover:bg-blue-50 transition">
                            <td class="px-5 py-3 align-top">
                                <div class="font-bold text-gray-900 text-sm">{{ $jadwal->matkul->nama_matkul }}</div>
                                <div class="text-xs text-gray-600 mt-1 flex gap-2">
                                    <!-- Saya perbaiki class text-white-700 jadi text-red-700 agar tulisannya terlihat -->
                                    <span class="bg-red-100 text-red-700 font-bold px-2 rounded">{{ $jadwal->matkul->semester_paket }} Semester</span>    
                                    <span class="bg-blue-100 text-blue-700 px-1.5 rounded">{{ $jadwal->matkul->sks }} SKS</span>
                                    <span class="border border-gray-300 px-1.5 rounded text-gray-700">Kelas: {{ $jadwal->kelas->singkatan }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3 align-top">
                                <div class="font-bold text-gray-800 text-sm">{{ $jadwal->hari }}</div>
                                <div class="text-xs text-gray-600">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</div>
                                <div class="text-[10px] uppercase text-gray-500 font-bold mt-1">Rg. {{ $jadwal->ruang->nama_ruang }}</div>
                            </td>
                            <td class="px-5 py-3 text-center align-top">
                                <span class="{{ $isPenuh ? 'text-red-600 bg-red-100' : 'text-green-700 bg-green-100' }} px-2 py-1 rounded text-xs font-bold">
                                    {{ $terisi }} / {{ $jadwal->kuota_kelas }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right align-top">
                                @if($isPenuh)
                                    <button disabled class="bg-gray-200 text-gray-500 px-3 py-1.5 rounded text-xs font-bold cursor-not-allowed">Penuh</button>
                                @else
                                    <button wire:click="ambilJadwal({{ $jadwal->id }})" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded text-xs font-bold shadow-sm transition">Ambil</button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-5 py-6 text-center text-sm text-gray-500">Belum ada jadwal yang dibuka untuk program studi Anda.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @else
            <!-- TAMPILAN SAAT KATALOG DIKUNCI KARENA MENUNGGU VERIFIKASI / ACC -->
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-8 text-center mt-6">
                <svg class="w-12 h-12 text-blue-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                <h3 class="text-lg font-bold text-blue-900">Katalog Jadwal Terkunci</h3>
                <p class="text-blue-700 mt-1">Anda tidak dapat merubah KRS karena saat ini sedang dalam proses verifikasi atau sudah disetujui oleh Dosen Wali.</p>
            </div>
        @endif

    @endif
</div>