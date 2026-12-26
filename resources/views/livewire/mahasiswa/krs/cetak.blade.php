<div class="max-w-4xl mx-auto p-8">
    <!-- Tombol Print (Sembunyi saat dicetak) -->
    <div class="mb-6 flex justify-end no-print">
        <button onclick="window.print()" class="bg-blue-600 text-white px-5 py-2 rounded shadow font-bold hover:bg-blue-700">Print KRS</button>
        <a href="/mhs/krs" class="ml-3 bg-gray-500 text-white px-5 py-2 rounded shadow font-bold hover:bg-gray-600">Kembali</a>
    </div>

    <!-- KOP SURAT & BARCODE -->
    <div class="flex items-center justify-between border-b-4 border-black pb-4 mb-6">
        <!-- Kiri: Logo Kampus -->
        @if($kampus && $kampus->logo_path)
            <img src="{{ Storage::url($kampus->logo_path) }}" class="h-24 w-24 object-contain">
        @else
            <div class="h-24 w-24 bg-gray-200 flex items-center justify-center text-xs text-center font-bold">Logo<br>Kampus</div>
        @endif
        
        <!-- Tengah: Identitas Kampus -->
        <div class="text-center flex-1 px-4">
            <h1 class="text-xl font-bold uppercase">{{ $kampus->nama_kampus ?? 'NAMA KAMPUS' }}</h1>
            <p class="text-sm mt-1">{{ $kampus->alamat ?? 'Alamat Kampus' }}</p>
            <p class="text-sm">Website: {{ $kampus->website ?? '-' }} | Email: {{ $kampus->email_kampus ?? '-' }}</p>
        </div>
        
        <!-- Kanan: Barcode / QR Code Validasi KRS -->
        <div class="h-24 w-24 flex items-center justify-end">
            <!-- Men-generate QR Code otomatis berisi ID KRS dan NIM Mahasiswa -->
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=90x90&data=KRS-VALIDATION-{{ $krs->id }}-{{ $krs->mahasiswa->nim }}" class="h-20 w-20 object-contain border border-gray-300 p-1">
        </div>
    </div>

    <h2 class="text-2xl font-bold text-center underline mb-6">KARTU RENCANA STUDI (KRS)</h2>

    <!-- INFO MAHASISWA -->
    <table class="w-full mb-6 text-sm font-bold">
        <tr>
            <td class="w-32 py-1">Nama Mahasiswa</td>
            <td class="w-4">:</td>
            <td>{{ $krs->mahasiswa->nama_lengkap }}</td>
            <td class="w-32 py-1">Tahun Akademik</td>
            <td class="w-4">:</td>
            <td>{{ $krs->periode->nama_tahun }}</td>
        </tr>
        <tr>
            <td class="py-1">NIM</td>
            <td>:</td>
            <td>{{ $krs->mahasiswa->nim }}</td>
            <td class="py-1">Semester</td>
            <td>:</td>
            <td>{{ $krs->semester_ke }}</td>
        </tr>
        <tr>
            <td class="py-1">Program Studi</td>
            <td>:</td>
            <td>{{ $krs->mahasiswa->prodi->nama_prodi }}  {{ $krs->mahasiswa->prodi->jenjang }}  </td>
            <td class="py-1">Dosen Wali</td>
            <td>:</td>
            <td>{{ $krs->mahasiswa->perwalian->dosenWali->nama_dosen ?? '-' }}</td>
        </tr>
    </table>

   <table class="w-full border-collapse border border-black mb-8 text-sm">
        <thead>
            <tr class="bg-gray-100 text-center">
                <th class="border border-black py-2 px-2">No</th>
                <th class="border border-black py-2 px-2">Kode MK</th>
                <th class="border border-black py-2 px-2">Mata Kuliah</th>
                <th class="border border-black py-2 px-2">SKS</th>
                <th class="border border-black py-2 px-2">Kelas</th>
            </tr>
        </thead>
        <tbody>
            @php $totalSks = 0; @endphp
            @foreach($krs->details as $index => $dtl)
            @php $totalSks += $dtl->jadwal->matkul->sks; @endphp
            <tr>
                <td class="border border-black py-2 px-2 text-center">{{ $index + 1 }}</td>
                <td class="border border-black py-2 px-2 text-center">{{ $dtl->jadwal->matkul->kode_matkul }}</td>
                <td class="border border-black py-2 px-2">{{ $dtl->jadwal->matkul->nama_matkul }}</td>
                <td class="border border-black py-2 px-2 text-center">{{ $dtl->jadwal->matkul->sks }}</td>
                <td class="border border-black py-2 px-2 text-center">{{ $dtl->jadwal->kelas->singkatan ?? '-' }}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="3" class="border border-black py-2 px-4 text-right font-bold">Total SKS Diambil</td>
                <td class="border border-black py-2 px-2 text-center font-bold">{{ $totalSks }}</td>
                <td class="border border-black"></td>
            </tr>
        </tbody>
    </table>

    <!-- BAGIAN TANDA TANGAN (POSISI DITUKAR) -->
    <div class="grid grid-cols-3 gap-4 text-center text-sm">
        
        <!-- Kiri: Kaprodi -->
        <div>
            <p class="mb-20">Mengetahui,<br>Ketua Program Studi</p>
            
            @if($kaprodi)
                <p class="font-bold underline">{{ $kaprodi->dosen->nama_dosen }}</p>
                <p>NIDN: {{ $kaprodi->dosen->nidn }}</p>
            @else
                <p class="font-bold underline text-red-600 italic">Belum Ditentukan</p>
                <p>NIDN: -</p>
            @endif
        </div>

        <!-- Tengah: Dosen Wali -->
        <div>
            <p class="mb-20">Menyetujui,<br>Dosen Wali</p>
            <p class="font-bold underline">{{ $krs->mahasiswa->perwalian->dosenWali->nama_dosen ?? '-' }}</p>
            <p>NIDN: {{ $krs->mahasiswa->perwalian->dosenWali->nidn ?? '-' }}</p>
        </div>
        
        <!-- Kanan: Mahasiswa (beserta Tanggal) -->
        <div>
            <p class="mb-20">{{ $kampus->kota_kampus ?? 'Kota' }}, {{ date('d F Y') }}<br>Mahasiswa,</p>
            <p class="font-bold underline">{{ $krs->mahasiswa->nama_lengkap }}</p>
            <p>NIM: {{ $krs->mahasiswa->nim }}</p>
        </div>

    </div>
</div>