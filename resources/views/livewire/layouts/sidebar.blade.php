<aside class="w-64 bg-blue-900 text-white flex flex-col h-full shadow-xl">
    <div class="h-16 flex items-center justify-center border-b border-blue-800">
        <h1 class="text-xl font-extrabold tracking-widest">LUMINAR</h1>
    </div>

    <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
        <a href="/dashboard" wire:navigate class="block px-4 py-2.5 rounded-lg hover:bg-blue-800 transition">Beranda</a>

        <!-- Menu Khusus Admin Kampus -->
        @if(auth()->user()->role === 'Admin Kampus')
            <div class="pt-4 pb-1 text-xs text-blue-400 font-bold uppercase">Master Data</div>
            <a href="/admin/master-fakultas" wire:navigate class="block px-4 py-2.5 rounded-lg hover:bg-blue-800 transition">Data Fakultas</a>
            <a href="/admin/master-prodi" wire:navigate class="block px-4 py-2.5 rounded-lg hover:bg-blue-800 transition">Data Program Studi</a>
            <a href="/admin/master-gedung" wire:navigate class="block px-4 py-2.5 rounded-lg hover:bg-blue-800 transition">Data Gedung Kampus</a>
            <a href="/admin/master-ruang" wire:navigate class="block px-4 py-2.5 rounded-lg hover:bg-blue-800 transition">Data Ruang Kuliah</a>
            <a href="/admin/master-dosen" wire:navigate class="block px-4 py-2.5 rounded-lg hover:bg-blue-800 transition">Data Dosen</a>
            <a href="/admin/master-kelas-angkatan" wire:navigate class="block px-4 py-2.5 rounded-lg hover:bg-blue-800 transition">Master Kelas</a>
            <a href="/admin/master-kelas" wire:navigate class="block px-4 py-2.5 rounded-lg hover:bg-blue-800 transition">Kelas Perwalian</a>
            <a href="/admin/master-mahasiswa" wire:navigate class="block px-4 py-2.5 rounded-lg hover:bg-blue-800 transition">Data Mahasiswa</a>
            <a href="/admin/master-tahun-akademik" wire:navigate class="block px-4 py-2.5 rounded-lg hover:bg-blue-800 transition">Tahun Akademik</a>
            <a href="/admin/master-mata-kuliah" wire:navigate class="block px-4 py-2.5 rounded-lg hover:bg-blue-800 transition">Master Mata Kuliah</a>
            <a href="/admin/jadwal-kuliah" wire:navigate class="block px-4 py-2.5 rounded-lg hover:bg-blue-800 transition font-bold text-yellow-400">Jadwal Kuliah</a>
            <a href="/admin/profil-kampus" wire:navigate class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Profil Kampus</a>
            <a href="/admin/penetapan-rektor" wire:navigate class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Penetapan Rektor</a>
            <a href="/admin/template-ktm" wire:navigate class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Template KTM Digital</a>
            <a href="/admin/master-akademik" wire:navigate class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition text-yellow-400 font-bold">Konfigurasi Akademik</a>
            <a href="/admin/konversi" wire:navigate class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition text-yellow-400 font-bold">Konversi</a>
             <a href="/admin/struktural" wire:navigate class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition text-yellow-400 font-bold">Jabatan Struktural</a>

            @endif

<!-- JIKA YANG LOGIN ADALAH REKTOR -->
        @if(auth()->check() && auth()->user()->role === 'Rektor')
            <div class="px-6 mb-4 mt-2">
                <span class="bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded uppercase tracking-widest">Panel Eksekutif</span>
            </div>
            <a href="/rektor/dashboard" wire:navigate class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition font-bold text-yellow-400">Dashboard & TTD</a>
            <a href="{{ route('rektor.doswal') }}" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Monitoring Plotting Doswal</a>
            <a href="{{ route('rektor.jadwal') }}" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Monitoring Jadwal Universitas</a>
        @endif   

        <!-- Menu Khusus Mahasiswa -->
        @if(auth()->user()->role === 'Mahasiswa')
           <div class="px-6 mb-4 mt-2">
                <span class="bg-yellow-400 text-blue-900 text-[10px] font-bold px-2 py-1 rounded uppercase tracking-widest">Portal Mahasiswa</span>
            </div>

            <a href="/mhs/dashboard" wire:navigate class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Beranda</a>
           <!-- TOMBOL MENU KRS -->
            <a href="/mhs/krs" wire:navigate class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition flex justify-between items-center">
                Pengisian KRS
                <!-- Indikator titik hijau berkedip agar mahasiswa tahu ini penting -->
                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
            </a>
            <a href="/mhs/ktm" wire:navigate class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">KTM Digital</a>
            <a href="/mhs/jadwal" wire:navigate class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Jadwal & Absensi</a>
            <a href="/mhs/khs" wire:navigate class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Kartu Hasil Studi (KHS)</a>
            <!-- TOMBOL CETAK KONVERSI -->
                @php
                $mhsSidebar = \App\Models\Mahasiswa::where('user_id', auth()->id())->first();
            @endphp

            @if($mhsSidebar && $mhsSidebar->jalur_masuk === 'Transfer' && $mhsSidebar->status_konversi === 'Selesai')
                <a href="/mhs/konversi/cetak" target="_blank" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">
                    Cetak Hasil Konversi
                </a>
            @endif
        @endif

        <!-- JIKA YANG LOGIN ADALAH DOSEN -->
        @if(auth()->check() && auth()->user()->role === 'Dosen')
            <div class="px-6 mb-4 mt-2">
                <span class="bg-blue-500 text-white text-[10px] font-bold px-2 py-1 rounded uppercase tracking-widest">Portal Dosen</span>
            </div>
            
            <a href="/dosen/dashboard" wire:navigate class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Beranda</a>
            
            <div class="mt-4 mb-2 px-6 text-xs font-bold text-blue-300 uppercase tracking-wider">Perwalian</div>
            <a href="/dosen/perwalian" wire:navigate class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Validasi KRS</a>

            <div class="mt-4 mb-2 px-6 text-xs font-bold text-blue-300 uppercase tracking-wider">Perkuliahan</div>
            <a href="/dosen/perkuliahan" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition text-gray-400">Jurnal & Absensi</a>
        @endif
                <!-- MENU KAPRODI -->
        @if(auth()->user()->role === 'Kaprodi')
            <div class="px-4 py-2 text-xs font-bold text-gray-400 uppercase tracking-wider mt-4">Menu Kaprodi</div>
            <a href="{{ route('kaprodi.dashboard') }}" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Dashboard Prodi</a>
            <a href="{{ route('kaprodi.doswal') }}" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Plotting Dosen Wali</a>
            <a href="#" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Pantau Progress Mahasiswa</a>
            <a href="#" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Validasi Konversi Matra</a>
            <a href="#" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Audit Akademik Kelas</a>
            <a href="{{ route('kaprodi.jadwal') }}" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Audit Jadwal & Kelas</a>
        @endif

        <!-- MENU DEKAN -->
        @if(auth()->user()->role === 'Dekan')
            <div class="px-4 py-2 text-xs font-bold text-gray-400 uppercase tracking-wider mt-4">Menu Dekan</div>
            <a href="{{ route('dekan.dashboard') }}" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Dashboard Fakultas</a>
            <a href="#" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Statistik Lintas Prodi</a>
<a href="{{ route('dekan.doswal') }}" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Monitoring Perwalian</a>
<a href="{{ route('dekan.jadwal') }}" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Monitoring Jadwal Fakultas</a>
            <a href="#" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Audit Mutu Akademik</a>
        @endif

        <!-- MENU TU FAKULTAS -->
        @if(auth()->user()->role === 'Admin Fak')
            <div class="px-4 py-2 text-xs font-bold text-gray-400 uppercase tracking-wider mt-4">Operasional Fakultas</div>
            <a href="{{ route('tu.dashboard') }}" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Dashboard TU</a>
            <a href="#" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Manajemen Jadwal & Kelas</a>
            <a href="#" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Plotting Perwalian</a>
            <a href="#" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Data Mahasiswa Fakultas</a>
            <a href="#" class="block px-4 py-2.5 mx-2 rounded-lg hover:bg-blue-800 transition">Arsip KRS & KHS</a>
        @endif
    </nav>

    
    <!-- Tombol Logout -->
    <div class="p-4 border-t border-blue-800">
        <button wire:click="logout" class="w-full flex items-center justify-center px-4 py-2 bg-red-600 hover:bg-red-700 rounded-lg font-bold transition">
            <span wire:loading.remove wire:target="logout">Keluar Sistem</span>
            <span wire:loading wire:target="logout">Memproses...</span>
        </button>
    </div>
</aside>