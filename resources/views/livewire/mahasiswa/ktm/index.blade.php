<div>
    <!-- Tombol Khusus Mode Print -->
    <style>
        @media print {
            body * { visibility: hidden; }
            .print-area, .print-area * { visibility: visible; }
            .print-area { position: absolute; left: 0; top: 0; width: 100%; }
            .no-print { display: none !important; }
        }
    </style>

    <div class="mb-6 no-print">
        <h2 class="text-2xl font-bold text-gray-800">Kartu Tanda Mahasiswa (KTM)</h2>
    </div>

    <!-- JIKA FOTO BELUM ADA ATAU TEMPLATE/REKTOR BELUM LENGKAP -->
    @if(!$mahasiswa->foto_profil || !$template || !$rektor || !$rektor->ttd_path || !$kampus)
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 max-w-lg no-print">
            <h3 class="text-red-600 font-bold mb-2">Persyaratan Cetak KTM Belum Lengkap!</h3>
            <ul class="list-disc pl-5 text-sm text-gray-600 mb-6 space-y-1">
                @if(!$mahasiswa->foto_profil) <li class="text-red-500 font-bold">Anda belum mengunggah Pas Foto Resmi.</li> @endif
                @if(!$template) <li>Admin belum mengatur Template KTM untuk angkatan Anda.</li> @endif
                @if(!$rektor || !$rektor->ttd_path) <li>Tanda Tangan Rektor belum tersedia di sistem.</li> @endif
                @if(!$kampus) <li>Data Profil Kampus belum lengkap.</li> @endif
            </ul>

            @if(!$mahasiswa->foto_profil)
                <form wire:submit.prevent="simpanFoto">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Unggah Pas Foto (Latar Merah/Biru)</label>
                    <input type="file" wire:model="foto" class="block w-full border border-gray-300 rounded p-2 mb-3">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded font-bold shadow w-full">Simpan Foto</button>
                </form>
            @endif
        </div>
    @else

        <!-- AREA CETAK KTM -->
        <div class="no-print mb-4 flex justify-between items-center bg-blue-50 p-4 border border-blue-200 rounded-lg">
            <p class="text-sm text-blue-800 font-bold">KTM Anda siap dicetak. Gunakan kertas PVC atau Art Carton untuk hasil terbaik.</p>
            <button onclick="window.print()" class="bg-green-600 text-white px-5 py-2 rounded-lg font-bold shadow flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Cetak Sekarang
            </button>
        </div>

        <div class="print-area flex flex-col md:flex-row gap-6 items-center">
            
            <!-- BLANKO DEPAN -->
            <div class="relative w-[324px] h-[204px] rounded-xl overflow-hidden shadow-lg bg-white border border-gray-200">
                <img src="{{ Storage::url($template->blanko_depan_path) }}" class="absolute inset-0 w-full h-full object-cover z-0">
                
                <div class="absolute inset-0 z-10 p-4 flex flex-col justify-between">
                    <!-- Header Kampus -->
                    <div class="flex items-center gap-2 border-b border-gray-800/20 pb-1 mb-1">
                        @if($kampus->logo_path) <img src="{{ Storage::url($kampus->logo_path) }}" class="h-8"> @endif
                        <div class="leading-tight">
                            <h2 class="text-[10px] font-black uppercase text-gray-900">{{ $kampus->nama_kampus }}</h2>
                            <p class="text-[7px] font-medium text-gray-800">{{ $kampus->alamat }}</p>
                        </div>
                    </div>

                    <!-- Identitas Mahasiswa -->
                    <div class="flex gap-3">
                        <img src="{{ Storage::url($mahasiswa->foto_profil) }}" class="w-16 h-20 object-cover border-2 border-white shadow-sm rounded">
                        <div class="text-[9px] leading-tight flex-1 font-bold text-gray-900 space-y-1 mt-1">
                            <div>NIM: {{ $mahasiswa->nim }}</div>
                            <div class="text-[11px] uppercase">{{ $mahasiswa->nama_lengkap }}</div>
                            <div>Prodi: {{ $mahasiswa->prodi->nama_prodi }}</div>
                            <div>Fakultas: {{ $mahasiswa->prodi->fakultas->nama_fakultas }}</div>
                        </div>
                    </div>

                    <!-- Footer & TTD -->
                    <div class="flex justify-between items-end mt-1">
                        <!-- Barcode NIM via API -->
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=50x50&data={{ $mahasiswa->nim }}" class="w-10 h-10 border border-gray-300">
                        
                        <div class="text-center w-24">
                            <p class="text-[6px] text-gray-800">{{ $kampus->kota_kampus }}, {{ date('d M Y') }}</p>
                            <p class="text-[6px] font-bold text-gray-800">Rektor</p>
                            <img src="{{ Storage::url($rektor->ttd_path) }}" class="h-6 mx-auto my-0.5 object-contain mix-blend-multiply">
                            <p class="text-[6px] font-bold border-b border-gray-800 inline-block px-1">{{ $rektor->dosen->nama_dosen }}</p>
                            <p class="text-[5px]">NIDN. {{ $rektor->dosen->nidn }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BLANKO BELAKANG (Tata Tertib) -->
            <div class="relative w-[324px] h-[204px] rounded-xl overflow-hidden shadow-lg border border-gray-200">
                <img src="{{ Storage::url($template->blanko_belakang_path) }}" class="absolute inset-0 w-full h-full object-cover">
            </div>

        </div>
    @endif
</div>