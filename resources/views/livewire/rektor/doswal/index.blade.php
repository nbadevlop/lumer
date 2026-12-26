<div>
    <!-- HEADER -->
    <div class="mb-6 flex flex-col lg:flex-row justify-between lg:items-end gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Monitoring Perwalian Universitas</h2>
            <p class="text-gray-500 text-sm mt-1">Pengawasan penataan Dosen Wali dan progres mahasiswa secara nasional.</p>
        </div>

        @if($viewMode === 'table')
            <!-- Filter Bertingkat: Fakultas & Prodi -->
            <div class="flex flex-col sm:flex-row gap-3">
                <div>
                    <label class="text-xs font-bold text-gray-600 block mb-1">Filter Fakultas</label>
                    <select wire:model.live="fakultasFilter" class="text-sm border-gray-300 rounded-lg px-3 py-2 bg-white shadow-sm focus:ring-blue-500">
                        <option value="">-- Semua Fakultas --</option>
                        @foreach($daftarFakultas as $fak)
                            <option value="{{ $fak->id }}">{{ $fak->nama_fakultas }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-bold text-gray-600 block mb-1">Filter Jurusan / Prodi</label>
                    <select wire:model.live="prodiFilter" class="text-sm border-gray-300 rounded-lg px-3 py-2 bg-white shadow-sm focus:ring-blue-500">
                        <option value="">-- Semua Prodi --</option>
                        @foreach($daftarProdi as $prodi)
                            <option value="{{ $prodi->id }}">{{ $prodi->nama_prodi }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        @else
            <button wire:click="kembali" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded shadow font-bold text-sm transition flex items-center gap-2 self-start lg:self-auto">
                &larr; Kembali ke Daftar Universitas
            </button>
        @endif
    </div>

    <!-- ============================================== -->
    <!-- MODE 1: TABEL LINTAS FAKULTAS & PRODI           -->
    <!-- ============================================== -->
    @if($viewMode === 'table')
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-700 uppercase font-bold text-xs">
                    <tr>
                        <th class="px-5 py-4 border-b">Fakultas</th>
                        <th class="px-5 py-4 border-b">Jurusan / Prodi</th>
                        <th class="px-5 py-4 border-b text-center">Angkatan</th>
                        <th class="px-5 py-4 border-b text-center">Ruang</th>
                        <th class="px-5 py-4 border-b text-center">Singkatan</th>
                        <th class="px-5 py-4 border-b">Nama Dosen Wali</th>
                        <th class="px-5 py-4 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($kelasPerwalian as $kelas)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 font-semibold text-gray-700">{{ $kelas->prodi->fakultas->nama_fakultas ?? '-' }}</td>
                        <td class="px-5 py-3 font-bold text-blue-900">{{ $kelas->prodi->nama_prodi ?? '-' }}</td>
                        <td class="px-5 py-3 text-center">{{ $kelas->angkatan }}</td>
                        <td class="px-5 py-3 text-center">{{ $kelas->ruang }}</td>
                        <td class="px-5 py-3 text-center font-bold text-gray-800">{{ $kelas->singkatan }}</td>
                        <td class="px-5 py-3 font-medium">{{ $kelas->dosenWali->nama_dosen ?? 'Belum Ditentukan' }}</td>
                        <td class="px-5 py-3 text-center">
                            <button wire:click="lihatMahbim({{ $kelas->id }})" class="bg-teal-100 text-teal-700 hover:bg-teal-200 px-3 py-1.5 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1 mx-auto">
                                Lihat Mahbim 
                                <span class="bg-teal-600 text-white px-1.5 py-0.5 rounded-full text-[10px]">{{ $kelas->mahasiswa_count }}</span>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-5 py-8 text-center text-gray-500 font-bold italic">Tidak ada data plotting perwalian yang sesuai dengan filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    <!-- ============================================== -->
    <!-- MODE 2: DETAIL MAHASISWA BIMBINGAN (MAHBIM)    -->
    <!-- ============================================== -->
    @if($viewMode === 'detail' && $kelasTerpilih)
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-r-xl flex justify-between items-center shadow-sm">
            <div>
                <p class="text-xs font-bold text-blue-700 uppercase">
                    {{ $kelasTerpilih->prodi->fakultas->nama_fakultas ?? '-' }} &bull; {{ $kelasTerpilih->prodi->nama_prodi ?? '-' }}
                </p>
                <h3 class="text-lg font-black text-gray-800 mt-0.5">Dosen Wali: {{ $kelasTerpilih->dosenWali->nama_dosen ?? '-' }}</h3>
                <p class="text-xs text-gray-600 mt-1">Kelas: <span class="font-bold">{{ $kelasTerpilih->singkatan }}</span> | Angkatan: {{ $kelasTerpilih->angkatan }} | Ruang: {{ $kelasTerpilih->ruang }}</p>
            </div>
            <div class="text-right">
                <span class="text-3xl font-black text-blue-900">{{ count($detailMahasiswa) }}</span>
                <span class="text-xs font-bold text-gray-600 block">Mahasiswa Bimbingan</span>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-700 uppercase font-bold text-xs">
                    <tr>
                        <th class="px-5 py-4 border-b w-16 text-center">No</th>
                        <th class="px-5 py-4 border-b">NIM</th>
                        <th class="px-5 py-4 border-b">Nama Mahasiswa</th>
                        <th class="px-5 py-4 border-b text-center">Status (Ket)</th>
                        <th class="px-5 py-4 border-b text-center">Audit Akademik Rektor</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($detailMahasiswa as $index => $mhs)
                    <tr class="hover:bg-gray-50">
                        <td class="px-5 py-3 text-center">{{ $index + 1 }}</td>
                        <td class="px-5 py-3 font-bold text-gray-800">{{ $mhs->nim }}</td>
                        <td class="px-5 py-3 uppercase font-medium">{{ $mhs->nama_lengkap }}</td>
                        <td class="px-5 py-3 text-center">
                            @if($mhs->jalur_masuk === 'Transfer')
                                <span class="bg-purple-100 text-purple-800 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider">MATRA</span>
                            @else
                                <span class="bg-emerald-100 text-emerald-800 px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider">MAREG</span>
                            @endif
                        </td>
                        <td class="px-5 py-3 flex justify-center gap-2">
                            <!-- Link audit menggunakan namespace rute rektor -->
                            <a href="{{ route('rektor.audit.krs', ['id' => $mhs->nim]) }}" target="_blank" class="bg-blue-50 text-blue-600 border border-blue-200 hover:bg-blue-600 hover:text-white px-3 py-1 rounded text-xs font-bold transition">
                                KRS
                            </a>
                            <a href="{{ route('rektor.audit.khs', ['id' => $mhs->nim]) }}" target="_blank" class="bg-emerald-50 text-emerald-600 border border-emerald-200 hover:bg-emerald-600 hover:text-white px-3 py-1 rounded text-xs font-bold transition">
                                KHS
                            </a>
                            
                            @if($mhs->jalur_masuk === 'Transfer')
                            <a href="{{ route('rektor.audit.konversi', ['id' => $mhs->nim]) }}" target="_blank" class="bg-purple-50 text-purple-600 border border-purple-200 hover:bg-purple-600 hover:text-white px-3 py-1 rounded text-xs font-bold transition">
                                Konversi
                            </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-5 py-8 text-center text-gray-500 font-bold italic">Belum ada mahasiswa yang terdaftar di kelas perwalian ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>