<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Kartu Hasil Studi (KHS)</h2>
        <p class="text-gray-500 text-sm mt-1">Riwayat nilai akhir dan pencapaian akademik Anda setiap semester.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-blue-900">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-white uppercase">Tahun Akademik / Semester</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-white uppercase">Total SKS Diambil</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-white uppercase">SKS Lulus</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-white uppercase">IPS</th>
                    <th class="px-5 py-3 text-right text-xs font-bold text-white uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($riwayatKhs as $khs)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-5 py-4">
                        <div class="font-bold text-gray-900">{{ $khs->krs->periode->nama_tahun }}</div>
                        <div class="text-xs text-gray-500">Semester {{ $khs->krs->semester_ke }}</div>
                    </td>
                    <td class="px-5 py-4 text-center font-bold text-gray-700">{{ $khs->total_sks_diambil }} SKS</td>
                    <td class="px-5 py-4 text-center font-bold text-emerald-600">{{ $khs->total_sks_lulus }} SKS</td>
                    <td class="px-5 py-4 text-center">
                        <span class="text-lg font-black text-blue-700">{{ number_format($khs->ips_semester, 2) }}</span>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <a href="/mhs/khs/cetak/{{ $khs->id }}" target="_blank" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-bold shadow-sm transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                            Lihat / Cetak KHS
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-5 py-8 text-center text-gray-500">Anda belum memiliki riwayat KHS. KHS akan muncul setelah dosen memvalidasi nilai akhir Anda.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>