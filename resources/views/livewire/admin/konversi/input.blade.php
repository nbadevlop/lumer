<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Pemetaan Nilai Konversi</h2>
            <p class="text-gray-500 text-sm mt-1">{{ $mahasiswa->nama_lengkap }} ({{ $mahasiswa->nim }}) - {{ $mahasiswa->kampus_asal }}</p>
        </div>
        <a href="/admin/konversi" wire:navigate class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg font-bold shadow-sm transition">Kembali</a>
    </div>

    @if (session()->has('success_validasi')) <div class="bg-emerald-100 text-emerald-700 p-3 rounded-lg mb-4 font-bold">{{ session('success_validasi') }}</div> @endif
    @if (session()->has('error')) <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4 font-bold">{{ session('error') }}</div> @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- KOLOM INPUT -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 {{ $mahasiswa->status_konversi === 'Selesai' ? 'opacity-50 pointer-events-none' : '' }}">
                <h3 class="font-bold text-blue-900 border-b pb-2 mb-4">Input Mata Kuliah</h3>
                <form wire:submit.prevent="simpanMatkul" class="space-y-4">
                    <div>
                        <label class="text-[10px] font-bold text-gray-500 uppercase">Kode Matkul (Kampus Lama)</label>
                        <input type="text" wire:model="kode_mk_asal" class="w-full text-sm border-gray-300 rounded mt-1">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-gray-500 uppercase">Nama Matkul (Kampus Lama)</label>
                        <input type="text" wire:model="nama_mk_asal" class="w-full text-sm border-gray-300 rounded mt-1">
                    </div>
                    
                    <div class="border-t pt-4 mt-2">
                        <label class="text-[10px] font-bold text-emerald-600 uppercase">Diakui Sebagai (Kampus Baru)</label>
                        <select wire:model="matkul_id" class="w-full text-sm border-emerald-300 rounded mt-1 focus:ring-emerald-500">
                            <option value="">-- Pilih Mata Kuliah --</option>
                            @foreach($matkulTersedia as $mk)
                                <option value="{{ $mk->id }}">{{ $mk->kode_matkul }} - {{ $mk->nama_matkul }} ({{ $mk->sks }} SKS) (Semester {{ $mk->semester_paket }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-emerald-600 uppercase">Nilai Diakui</label>
                        <select wire:model="nilai_huruf" class="w-full text-sm border-emerald-300 rounded mt-1 focus:ring-emerald-500">
                            <option value="">-- Pilih Nilai --</option>
                            @foreach($skalaTersedia as $sk)
                                <option value="{{ $sk->nilai_huruf }}">{{ $sk->nilai_huruf }} (Bobot: {{ $sk->bobot }})</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 rounded hover:bg-blue-700 transition">Tambahkan</button>
                </form>
            </div>
        </div>

        <!-- KOLOM DAFTAR & VALIDASI -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-4">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-bold text-gray-500">Matkul Asal</th>
                            <th class="px-4 py-2 text-left text-xs font-bold text-gray-500">Diakui Sebagai</th>
                            <th class="px-4 py-2 text-center text-xs font-bold text-gray-500">SKS</th>
                            <th class="px-4 py-2 text-center text-xs font-bold text-gray-500">Nilai (Bobot)</th>
                            <th class="px-4 py-2 text-center text-xs font-bold text-gray-500">Mutu</th>
                            <th class="px-4 py-2 text-right text-xs font-bold text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($dataKonversi as $dk)
                        <tr class="text-sm hover:bg-gray-50">
                            <td class="px-4 py-2 text-gray-600">{{ $dk->kode_mk_asal }}<br><span class="text-xs">{{ $dk->nama_mk_asal }}</span></td>
                            <td class="px-4 py-2 font-bold text-emerald-700">{{ $dk->matkul->nama_matkul }}</td>
                            <td class="px-4 py-2 text-center font-bold">{{ $dk->sks_diakui }}</td>
                            <td class="px-4 py-2 text-center font-black">{{ $dk->nilai_huruf }} <span class="text-xs font-normal text-gray-500">({{ $dk->bobot }})</span></td>
                            <td class="px-4 py-2 text-center font-bold text-blue-700">{{ $dk->total_mutu }}</td>
                            <td class="px-4 py-2 text-right">
                                @if($mahasiswa->status_konversi === 'Belum')
                                    <button wire:click="hapusMatkul({{ $dk->id }})" class="text-red-600 hover:text-red-800 text-xs font-bold">Hapus</button>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500 text-sm">Belum ada data konversi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Panel Validasi -->
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200 flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Total SKS Diakui: <span class="font-bold text-gray-900">{{ $dataKonversi->sum('sks_diakui') }} SKS</span></p>
                    <p class="text-sm text-gray-600">Estimasi IPK Konversi: <span class="font-bold text-gray-900">{{ $dataKonversi->sum('sks_diakui') > 0 ? round($dataKonversi->sum('total_mutu') / $dataKonversi->sum('sks_diakui'), 2) : '0.00' }}</span></p>
                </div>
                <div>
                    @if($mahasiswa->status_konversi === 'Belum')
                        <button wire:click="validasiKonversi" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-2 rounded-lg shadow-sm">Validasi Konversi</button>
                    @else
                        <h2 class="bg-red-600 hover:bg-red-700 text-white font-bold px-4 py-2 rounded-lg shadow-sm text-sm">Validasi Final</h2>
                    @endif
                </div>
            </div>
        </div>

    </div>
</div>