<div>
    <!-- HEADER -->
    <div class="mb-6 flex flex-col md:flex-row justify-between md:items-end gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Audit & Monitoring Jadwal Kuliah</h2>
            <p class="text-gray-500 text-sm mt-1">Periode Aktif: <span class="font-bold text-blue-600">{{ $periodeAktif->nama_tahun ?? 'Belum diset' }}</span></p>
        </div>

        @if($viewMode === 'table')
            <div class="flex flex-col sm:flex-row gap-3">
                <!-- Dropdown Fakultas (Khusus Rektor) -->
                @if($role === 'Rektor')
                <div>
                    <label class="text-xs font-bold text-gray-600 block mb-1">Filter Fakultas</label>
                    <select wire:model.live="fakultasFilter" class="text-sm border-gray-300 rounded-lg px-3 py-1.5 focus:ring-blue-500">
                        <option value="">-- Semua Fakultas --</option>
                        @foreach($daftarFakultas as $fak)
                            <option value="{{ $fak->id }}">{{ $fak->nama_fakultas }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                
                <!-- Dropdown Prodi (Rektor & Dekan) -->
                @if($role === 'Rektor' || $role === 'Dekan')
                <div>
                    <label class="text-xs font-bold text-gray-600 block mb-1">Filter Jurusan/Prodi</label>
                    <select wire:model.live="prodiFilter" class="text-sm border-gray-300 rounded-lg px-3 py-1.5 focus:ring-blue-500">
                        <option value="">-- Semua Prodi --</option>
                        @foreach($daftarProdi as $prodi)
                            <option value="{{ $prodi->id }}">{{ $prodi->nama_prodi }} {{ $prodi->jenjang }} </option>
                        @endforeach
                    </select>
                </div>
                @endif
            </div>
        @else
            <button wire:click="kembali" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded shadow font-bold text-sm transition">
                &larr; Kembali ke Daftar Jadwal
            </button>
        @endif
    </div>

    <!-- ============================================== -->
    <!-- MODE 1: TABEL JADWAL KULIAH                   -->
    <!-- ============================================== -->
    @if($viewMode === 'table')
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto">
            <table id="tabelJadwal" class="w-full text-sm text-left whitespace-nowrap">
                <thead class="bg-gray-100 text-gray-700 uppercase font-bold text-[10px] tracking-wider">
                    <tr>
                        @if($role === 'Rektor' || $role === 'Dekan')
                        <th class="px-4 py-3 border-b">Fakultas & Prodi</th>
                        @else
                        <th class="px-4 py-3 border-b">Prodi & Jenjang</th>
                        @endif
                        <th class="px-4 py-3 border-b">Mata Kuliah (SKS/Smt)</th>
                        <th class="px-4 py-3 border-b">Kelas Lengkap</th>
                        <th class="px-4 py-3 border-b">Ruang & Gedung</th>
                        <th class="px-4 py-3 border-b text-center">Waktu</th>
                        <th class="px-4 py-3 border-b text-center">Kuota</th>
                        <th class="px-4 py-3 border-b text-center">Aksi (Audit)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($jadwalList as $jadwal)
                    <tr class="hover:bg-gray-50">
                        <!-- Identitas Prodi/Fakultas -->
                        <td class="px-4 py-3 font-bold text-blue-900">
                            {{ $jadwal->kelas->prodi->nama_prodi ?? '-' }} {{ $jadwal->kelas->prodi->jenjang ?? '-' }}<br>
                            <span class="text-xs text-gray-500 font-normal">
                                {{ ($role === 'Rektor' || $role === 'Dekan') ? ($jadwal->kelas->prodi->fakultas->nama_fakultas ?? '-') : 'Jenjang: '.($jadwal->kelas->prodi->jenjang ?? '-') }}
                            </span>
                        </td>
                        <!-- Matkul -->
                        <td class="px-4 py-3">
                            <span class="font-bold text-gray-800">{{ $jadwal->matkul->nama_matkul ?? '-' }}</span><br>
                            <span class="text-xs text-gray-600">{{ $jadwal->matkul->sks ?? '-' }} SKS | Semester {{ $jadwal->matkul->semester_paket ?? '-' }}</span>
                        </td>
                        <!-- Format Kelas Lengkap -->
                        <td class="px-4 py-3 font-semibold text-emerald-800">
                            {{ $jadwal->kelas->prodi->jenjang ?? '-' }} {{ $jadwal->kelas->prodi->nama_prodi ?? '-' }} -  {{ $jadwal->kelas->angkatan ?? '-' }} -  {{ $jadwal->kelas->nama_kelas ?? '-' }}
                        </td>
                        <!-- Ruang & Gedung -->
                        <td class="px-4 py-3">
                            <span class="font-bold">{{ $jadwal->ruang->nama_ruang ?? '-' }}</span><br>
                            <span class="text-xs text-gray-500">{{ $jadwal->ruang->gedung->nama_gedung ?? '-' }}
                                {{ $jadwal->ruang->lantai ?? '-' }}
                            </span>
                        </td>
                        <!-- Waktu -->
                        <td class="px-4 py-3 text-center">
                            <span class="font-bold text-gray-700">{{ $jadwal->hari }}</span><br>
                            <span class="text-xs">{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}</span>
                        </td>
                        <td class="px-4 py-3 text-center font-bold">{{ $jadwal->kuota_kelas }}</td>
                        <td class="px-4 py-3 text-center">
                            <button wire:click="lihatDetail({{ $jadwal->id }})" class="bg-blue-100 text-blue-700 hover:bg-blue-600 hover:text-white px-3 py-1.5 rounded text-xs font-bold transition">
                                Audit Kelas
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500 font-bold italic">Belum ada jadwal kuliah yang sesuai filter.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif

    <!-- ============================================== -->
    <!-- MODE 2: DETAIL KELAS & AUDIT AKADEMIK         -->
    <!-- ============================================== -->
    @if($viewMode === 'detail' && $jadwalTerpilih)
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-6 rounded-r-xl shadow-sm">
            <h3 class="text-lg font-black text-gray-800">{{ $jadwalTerpilih->matkul->nama_matkul ?? '-' }}</h3>
            <p class="text-sm text-gray-600 mt-1">Dosen Pengampu: <span class="font-bold">{{ $jadwalTerpilih->dosenPengajar->nama_dosen ?? '-' }}</span> | Kelas: <span class="font-bold">{{ $jadwalTerpilih->kelas->prodi->nama_prodi ?? '-' }} - Angkatan {{ $jadwalTerpilih->kelas->angkatan ?? '-' }} - Kelas {{ $jadwalTerpilih->kelas->nama_kelas ?? '-' }}</span></p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- PANEL PESERTA KELAS & STATISTIK ABSENSI -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h4 class="font-bold text-gray-700 mb-4 border-b pb-2">Peserta Kelas (KRS Disetujui)</h4>
                <ul class="divide-y divide-gray-100">
                    @forelse($pesertaKelas as $peserta)
                        @php
                            $nim = $peserta->krs->mahasiswa->nim ?? '';
                            $totalHadir = 0; $totalPertemuan = count($pertemuanKelas);
                            foreach($pertemuanKelas as $pk) {
                                $absenMhs = $pk->absensi->where('nim', $nim)->first();
                                if($absenMhs && $absenMhs->status_kehadiran === 'H') { $totalHadir++; }
                            }
                            $persentase = $totalPertemuan > 0 ? round(($totalHadir / $totalPertemuan) * 100) : 0;
                        @endphp
                        <li class="py-3 flex justify-between items-center">
                            <div>
                                <span class="font-bold text-sm">{{ $peserta->krs->mahasiswa->nama_lengkap ?? 'N/A' }}</span><br>
                                <span class="text-xs text-gray-500">NIM: {{ $nim }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-xs font-bold text-gray-500">Kehadiran</span><br>
                                <span class="font-black {{ $persentase >= 75 ? 'text-emerald-600' : 'text-red-500' }}">{{ $persentase }}%</span>
                            </div>
                        </li>
                    @empty
                        <li class="py-4 text-xs text-gray-500 italic text-center">Belum ada mahasiswa yang memprogram kelas ini.</li>
                    @endforelse
                </ul>
            </div>

            <!-- PANEL AUDIT MATERI & LOG ABSENSI PERTEMUAN -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h4 class="font-bold text-gray-700 mb-4 border-b pb-2">Audit Materi & Absensi (Per Pertemuan)</h4>
                <div class="space-y-4">
                    @forelse($pertemuanKelas as $pertemuan)
                        <div class="border rounded-lg p-3 bg-gray-50 relative">
                            <span class="absolute top-3 right-3 text-[10px] font-bold px-2 py-1 rounded {{ $pertemuan->status_absen === 'Divalidasi' ? 'bg-emerald-100 text-emerald-800' : 'bg-yellow-100 text-yellow-800' }}">{{ $pertemuan->status_absen ?? 'Draft' }}</span>
                            
                            <h5 class="text-sm font-bold text-blue-900">Pertemuan {{ $pertemuan->pertemuan_ke }}</h5>
                            <p class="text-xs text-gray-500 mb-2">{{ \Carbon\Carbon::parse($pertemuan->tanggal_pertemuan)->format('d M Y') }}</p>
                            
                            <div class="mb-2">
                                <span class="text-[10px] font-bold uppercase text-gray-400 block">Materi Pembahasan:</span>
                                <p class="text-sm text-gray-700 font-medium">{{ $pertemuan->materi_pembahasan ?? 'Belum ada materi.' }}</p>
                            </div>
                            
                            <div class="flex gap-2 mt-3 pt-3 border-t">
                                <span class="text-xs bg-white border px-2 py-1 rounded font-bold text-emerald-600">H: {{ $pertemuan->absensi->where('status_kehadiran', 'H')->count() }}</span>
                                <span class="text-xs bg-white border px-2 py-1 rounded font-bold text-blue-600">S: {{ $pertemuan->absensi->where('status_kehadiran', 'S')->count() }}</span>
                                <span class="text-xs bg-white border px-2 py-1 rounded font-bold text-yellow-600">I: {{ $pertemuan->absensi->where('status_kehadiran', 'I')->count() }}</span>
                                <span class="text-xs bg-white border px-2 py-1 rounded font-bold text-red-600">A: {{ $pertemuan->absensi->where('status_kehadiran', 'A')->count() }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-gray-500 italic text-center">Dosen belum membuat log pertemuan untuk kelas ini.</p>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
    <!-- SCRIPT DATATABLES & LIVEWIRE HOOK -->
    @push('styles')
        <!-- Jika Anda belum meload CSS DataTables di layout utama -->
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    @endpush

    @push('scripts')
        <!-- Jika Anda belum meload JS DataTables di layout utama -->
        <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
        
        <script>
            function initDataTable() {
                if ($.fn.DataTable.isDataTable('#tabelJadwal')) {
                    $('#tabelJadwal').DataTable().destroy();
                }
                
                if ($('#tabelJadwal').length) {
                    $('#tabelJadwal').DataTable({
                        "pageLength": 10,
                        "language": {
                            "search": "Cari Jadwal/Matkul:",
                            "lengthMenu": "Tampilkan _MENU_ jadwal",
                            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ jadwal",
                            "infoEmpty": "Tidak ada data jadwal",
                            "zeroRecords": "Jadwal tidak ditemukan",
                            "paginate": {
                                "next": "Lanjut",
                                "previous": "Kembali"
                            }
                        }
                    });
                }
            }

            // Inisialisasi saat pertama halaman dimuat
            document.addEventListener('DOMContentLoaded', function () {
                initDataTable();
            });

            // Re-inisialisasi setiap kali Livewire selesai memproses filter/dropdown
            document.addEventListener('livewire:updated', function () {
                initDataTable();
            });
        </script>
    @endpush
</div>