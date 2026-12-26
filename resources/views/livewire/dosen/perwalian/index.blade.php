<div>
    @if (session()->has('success')) <div class="bg-green-100 text-green-700 p-3 rounded mb-4 font-bold border border-green-300">{{ session('success') }}</div> @endif
    @if (session()->has('error')) <div class="bg-red-100 text-red-700 p-3 rounded mb-4 font-bold border border-red-300">{{ session('error') }}</div> @endif

    @if(!$detailMode)
    <!-- FASE 1: DAFTAR MAHASISWA BINAAN -->
    <div class="mb-6"><h2 class="text-2xl font-bold text-gray-800">Validasi KRS Mahasiswa Binaan</h2></div>
    
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-blue-900">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-white uppercase">Mahasiswa</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-white uppercase">Smt</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-white uppercase">Status KRS</th>
                    <th class="px-5 py-3 text-right text-xs font-bold text-white uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @foreach($mahasiswaBinaan as $mhs)
                @php 
                    $krs = $mhs->krs->first(); 
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-4">
                        <div class="font-bold text-gray-900">{{ $mhs->nama_lengkap }}</div>
                        <div class="text-xs text-gray-500">NIM: {{ $mhs->nim }}</div>
                    </td>
                    <td class="px-5 py-4 text-center font-bold">{{ $mhs->semester_berjalan }}</td>
                    <td class="px-5 py-4 text-center">
                        @if(!$krs || is_null($krs->tgl_pengajuan) && $krs->status_approval !== 'Ditolak')
                            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-bold">Belum Diajukan</span>
                        @elseif($krs->status_approval === 'Pending')
                            <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-xs font-bold animate-pulse border border-yellow-300">Menunggu ACC</span>
                        @elseif($krs->status_approval === 'Disetujui')
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs font-bold border border-green-300">Disetujui</span>
                        @elseif($krs->status_approval === 'Ditolak')
                            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-bold border border-red-300">Revisi</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 text-right">
                        @if($krs && $krs->tgl_pengajuan)
                            <button wire:click="bukaDetail({{ $krs->id }})" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-1.5 rounded text-xs font-bold shadow-sm transition">Lihat KRS</button>
                        @else
                            <button disabled class="bg-gray-200 text-gray-400 px-4 py-1.5 rounded text-xs font-bold cursor-not-allowed">Belum Siap</button>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @else
    <!-- FASE 2: DETAIL REVIEW & EKSEKUSI KRS -->
    <div class="mb-4 flex items-center justify-between">
        <h2 class="text-2xl font-bold text-gray-800">Review KRS: {{ $krsAktif->mahasiswa->nama_lengkap }}</h2>
        <button wire:click="tutupDetail" class="text-gray-500 hover:text-gray-800 font-bold flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-blue-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-blue-900 uppercase">Waktu & Hari</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-blue-900 uppercase">Mata Kuliah</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-blue-900 uppercase">SKS</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @php $totalSks = 0; @endphp
                @foreach($krsAktif->details as $dtl)
                @php $totalSks += $dtl->jadwal->matkul->sks; @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 align-top text-sm">
                        <span class="font-bold text-gray-800">{{ $dtl->jadwal->hari }}</span><br>
                        <span class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($dtl->jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($dtl->jadwal->jam_selesai)->format('H:i') }}</span>
                    </td>
                    <td class="px-5 py-3 align-top">
                        <div class="font-bold text-gray-900 text-sm">{{ $dtl->jadwal->matkul->nama_matkul }}</div>
                        <div class="text-xs text-gray-600 mt-1">Smt {{ $dtl->jadwal->matkul->semester_paket }} | Kls: {{ $dtl->jadwal->kelas->singkatan ?? '-' }}</div>
                    </td>
                    <td class="px-5 py-3 align-top text-center font-bold text-blue-700 text-lg">{{ $dtl->jadwal->matkul->sks }}</td>
                </tr>
                @endforeach
                <tr class="bg-blue-900">
                    <td colspan="2" class="px-5 py-3 text-right font-bold text-white uppercase tracking-wider">Total SKS Diambil</td>
                    <td class="px-5 py-3 text-center font-black text-xl text-yellow-400">{{ $totalSks }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Panel Eksekusi Dosen -->
    @if($krsAktif->status_approval === 'Pending' || $krsAktif->status_approval === 'Ditolak')
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col md:flex-row gap-6">
        <div class="flex-1">
            <label class="block text-sm font-bold text-gray-700 mb-2">Catatan Revisi (Hanya jika ditolak)</label>
            <textarea wire:model="catatan_revisi" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-blue-500" rows="3" placeholder="Contoh: Tolong hapus matkul pilihan, ambil matkul wajib dulu..."></textarea>
            @error('catatan_revisi') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </div>
        <div class="flex flex-col gap-3 justify-end md:w-48">
            <button wire:click="tolakKrs" class="w-full bg-red-100 hover:bg-red-200 border border-red-300 text-red-700 px-4 py-2.5 rounded-lg font-bold transition">Tolak & Revisi</button>
            <button wire:click="setujuiKrs" class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2.5 rounded-lg font-bold shadow-sm transition">Setujui (ACC KRS)</button>
        </div>
    </div>
    @endif
    @endif
</div>