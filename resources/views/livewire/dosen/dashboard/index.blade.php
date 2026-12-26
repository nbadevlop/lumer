<div>
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Selamat Datang, {{ $dosen->nama_dosen }}!</h1>
        <p class="text-gray-500 mt-1">NIDN: {{ $dosen->nidn }} | Sistem Informasi Akademik LUMINAR</p>
    </div>

    @if(!$periodeAktif)
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r">
            <p class="text-red-700 font-bold">Sistem Sedang Libur. Tidak ada periode akademik yang aktif saat ini.</p>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Notifikasi Perwalian (KRS) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex items-center gap-4">
            <div class="w-14 h-14 bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-bold uppercase tracking-wider">Antrean Validasi KRS</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <span class="text-3xl font-black {{ $krsPending > 0 ? 'text-red-600' : 'text-green-600' }}">{{ $krsPending }}</span>
                    <span class="text-sm font-medium text-gray-500">Mahasiswa</span>
                </div>
            </div>
        </div>

        <!-- Info Semester Aktif -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex items-center gap-4">
            <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-bold uppercase tracking-wider">Semester Aktif</p>
                <p class="text-2xl font-black text-gray-800 mt-1">{{ $periodeAktif ? $periodeAktif->nama_tahun : '-' }}</p>
            </div>
        </div>
    </div>

    <!-- Jadwal Mengajar Hari Ini -->
    <div class="bg-white shadow-sm border border-gray-200 rounded-xl overflow-hidden">
        <div class="bg-blue-900 px-5 py-3 flex justify-between items-center">
            <h3 class="text-white font-bold tracking-wide">Jadwal Mengajar Hari Ini ({{ $hariIni }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Waktu & Ruang</th>
                        <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Mata Kuliah</th>
                        <th class="px-5 py-3 text-center text-xs font-bold text-gray-500 uppercase">Kelas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($jadwalHariIni as $jadwal)
                    <tr class="hover:bg-blue-50 transition">
                        <td class="px-5 py-3 align-top">
                            <div class="font-bold text-gray-900 text-sm">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</div>
                            <div class="text-xs text-gray-500 mt-1">Rg. {{ $jadwal->ruang->nama_ruang }}</div>
                        </td>
                        <td class="px-5 py-3 align-top">
                            <div class="font-bold text-gray-900 text-sm">{{ $jadwal->matkul->nama_matkul }}</div>
                            <div class="text-xs text-blue-600 mt-1 font-bold">{{ $jadwal->matkul->sks }} SKS | Smt {{ $jadwal->matkul->semester_paket }}</div>
                        </td>
                        <td class="px-5 py-3 text-center align-top">
                            <span class="bg-gray-100 border border-gray-300 text-gray-800 px-3 py-1 rounded text-xs font-bold">{{ $jadwal->kelas->singkatan }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-5 py-8 text-center text-sm text-gray-500">Alhamdulillah, Anda tidak memiliki jadwal mengajar hari ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>