<div class="max-w-4xl mx-auto p-8 text-sm">
    <!-- Tombol Print -->
    <div class="mb-6 flex justify-end no-print">
        <button onclick="window.print()" class="bg-teal-600 text-white px-5 py-2 rounded shadow font-bold hover:bg-teal-700">Print Dokumen</button>
    </div>

    <!-- KOP SURAT KAMPUS -->
    <div class="flex items-center justify-between border-b-4 border-black pb-4 mb-6">
        @if($kampus && $kampus->logo_path)
            <img src="{{ Storage::url($kampus->logo_path) }}" class="h-24 w-24 object-contain">
        @else
            <div class="h-24 w-24 bg-gray-200 flex items-center justify-center text-xs text-center font-bold">Logo<br>Kampus</div>
        @endif
        <div class="text-center flex-1">
            <h1 class="text-xl font-bold uppercase">{{ $kampus->nama_kampus ?? 'NAMA KAMPUS' }}</h1>
            <p class="text-sm mt-1">{{ $kampus->alamat ?? 'Alamat Lengkap Kampus' }}</p>
            <p class="text-sm">Website: {{ $kampus->website ?? '-' }} | Email: {{ $kampus->email_kampus ?? '-' }}</p>
        </div>
        <div class="h-24 w-24"></div> 
    </div>

    <h2 class="text-xl font-bold text-center underline mb-6">HASIL PENETAPAN KONVERSI MATA KULIAH</h2>

    <!-- IDENTITAS MAHASISWA -->
    <table class="w-full mb-6 text-sm font-bold">
        <tr>
            <td class="w-40 py-1">Nama Mahasiswa</td><td class="w-4">:</td><td>{{ $mahasiswa->nama_lengkap }}</td>
            <td class="w-32 py-1">Kampus Asal</td><td class="w-4">:</td><td>{{ $mahasiswa->kampus_asal }}</td>
        </tr>
        <tr>
            <td class="py-1">NIM</td><td>:</td><td>{{ $mahasiswa->nim }}</td>
            <td class="py-1">Program Studi Asal</td><td>:</td><td>{{ $mahasiswa->prodi_asal ?? '-' }}</td>
        </tr>
        <tr>
            <td class="py-1">Program Studi Tujuan</td><td>:</td><td colspan="4">{{ $mahasiswa->prodi->nama_prodi ?? '-' }} ({{ $mahasiswa->prodi->jenjang ?? 'S1' }})</td>
        </tr>
    </table>

    <!-- TABEL MATA KULIAH KONVERSI -->
    <table class="w-full border-collapse border border-black mb-4 text-xs">
        <thead class="bg-gray-100 text-center">
            <tr>
                <th colspan="2" class="border border-black p-2">Mata Kuliah Kampus Asal</th>
                <th colspan="4" class="border border-black p-2">Diakui Sebagai (Kampus Baru)</th>
            </tr>
            <tr>
                <th class="border border-black p-2">Kode MK</th>
                <th class="border border-black p-2">Nama Mata Kuliah</th>
                <th class="border border-black p-2">Mata Kuliah Diakui</th>
                <th class="border border-black p-2 w-16">SKS</th>
                <th class="border border-black p-2 w-16">Nilai</th>
                <th class="border border-black p-2 w-16">Mutu</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dataKonversi as $dk)
            <tr>
                <td class="border border-black p-2 text-center">{{ $dk->kode_mk_asal }}</td>
                <td class="border border-black p-2">{{ $dk->nama_mk_asal }}</td>
                <td class="border border-black p-2 font-bold">{{ $dk->matkul->kode_matkul }} - {{ $dk->matkul->nama_matkul }}</td>
                <td class="border border-black p-2 text-center font-bold">{{ $dk->sks_diakui }}</td>
                <td class="border border-black p-2 text-center font-bold">{{ $dk->nilai_huruf }}</td>
                <td class="border border-black p-2 text-center">{{ $dk->total_mutu }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- TOTAL PERHITUNGAN -->
    <div class="border border-black p-4 mb-8 bg-gray-50 flex justify-between font-bold text-sm">
        <div>
            <p>Total SKS Diakui : <span class="text-base">{{ $mahasiswa->sks_konversi }} SKS</span></p>
            <p class="mt-1">Total Mutu : <span class="text-base">{{ $mahasiswa->mutu_konversi }}</span></p>
        </div>
        <div class="text-right flex items-center gap-4">
            <span class="text-gray-600 uppercase tracking-widest text-xs">Indeks Prestasi Konversi:</span>
            <span class="text-3xl font-black text-black">{{ number_format($mahasiswa->ipk_konversi, 2) }}</span>
        </div>
    </div>

    <!-- TANDA TANGAN & BARCODE -->
    <div class="flex justify-between items-end text-center text-xs mt-10">
        <div class="w-32 flex flex-col items-center">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=KONV-{{ $mahasiswa->nim }}-{{ $mahasiswa->sks_konversi }}" class="w-20 h-20 mb-2 border p-1">
            <p class="text-[9px] font-bold">Validasi Sistem</p>
        </div>

        <div class="w-48">
            <p class="mb-20">Dekan,</p>
            @if($dekan)
                <p class="font-bold underline">{{ $dekan->dosen->nama_dosen }}</p><p>NIDN: {{ $dekan->dosen->nidn }}</p>
            @else
                <p class="font-bold text-red-600 italic">Belum Ditentukan</p><p>NIDN: -</p>
            @endif
        </div>

        <div class="w-48">
            <p class="mb-20">{{ $kampus->kota_kampus ?? 'Kota' }}, {{ date('d F Y') }}<br>Ketua Program Studi,</p>
            @if($kaprodi)
                <p class="font-bold underline">{{ $kaprodi->dosen->nama_dosen }}</p><p>NIDN: {{ $kaprodi->dosen->nidn }}</p>
            @else
                <p class="font-bold text-red-600 italic">Belum Ditentukan</p><p>NIDN: -</p>
            @endif
        </div>
    </div>
</div>