<div class="max-w-4xl mx-auto p-8 text-sm">
    <div class="mb-6 flex justify-end no-print">
        <button onclick="window.print()" class="bg-blue-600 text-white px-5 py-2 rounded shadow font-bold hover:bg-blue-700">Print KHS</button>
    </div>

    <!-- KOP SURAT (IDENTITAS KAMPUS) -->
    <div class="flex items-center justify-between border-b-4 border-black pb-4 mb-6">
        @if($kampus && $kampus->logo_path)
            <img src="{{ Storage::url($kampus->logo_path) }}" class="h-24 w-24 object-contain">
        @else
            <div class="h-24 w-24 bg-gray-200 flex items-center justify-center text-xs text-center font-bold">Logo<br>Kampus</div>
        @endif
        <div class="text-center flex-1">
            <h1 class="text-xl font-bold uppercase">{{ $kampus->nama_kampus ?? 'NAMA KAMPUS' }}</h1>
            <p class="text-sm mt-1">{{ $kampus->alamat ?? 'Alamat Kampus' }}</p>
            <p class="text-sm">Website: {{ $kampus->website ?? '-' }} | Email: {{ $kampus->email_kampus ?? '-' }}</p>
        </div>
        <div class="h-24 w-24"></div> 
    </div>

    <h2 class="text-2xl font-bold text-center underline mb-6">KARTU HASIL STUDI (KHS)</h2>

    <!-- TABEL IDENTITAS KHS -->
    <table class="w-full mb-6 text-sm font-bold">
        <tr>
            <td class="w-32 py-1">Nama Mahasiswa</td>
            <td class="w-4">:</td>
            <td>{{ $khs->krs->mahasiswa->nama_lengkap }}</td>
            <td class="w-32 py-1">Tahun Ajaran</td>
            <td class="w-4">:</td>
            <td>{{ $khs->krs->periode->nama_tahun }}</td>
        </tr>
        <tr>
            <td class="py-1">NIM</td>
            <td>:</td>
            <td>{{ $khs->krs->mahasiswa->nim }}</td>
            <td class="py-1">Semester</td>
            <td>:</td>
            <td>{{ $khs->krs->semester_ke }}</td>
        </tr>
        <tr>
            <td class="py-1">Program Studi</td>
            <td>:</td>
            <td colspan="4">{{ $khs->krs->mahasiswa->prodi->nama_prodi }}</td>
        </tr>
        <tr>
            <td class="py-1">Jenjang</td>
            <td>:</td>
            <td colspan="4">{{ $khs->krs->mahasiswa->prodi->jenjang ?? 'S1' }}</td>
        </tr>
    </table>

    <!-- TABEL NILAI MATA KULIAH -->
    <table class="w-full border-collapse border border-black mb-4 text-sm">
        <thead class="bg-gray-100 text-center">
            <tr>
                <th class="border border-black p-2">Kode MK</th>
                <th class="border border-black p-2">Mata Kuliah</th>
                <th class="border border-black p-2">SKS (K)</th>
                <th class="border border-black p-2">Nilai (N)</th>
                <th class="border border-black p-2">Mutu (K x N)</th>
            </tr>
        </thead>
        <tbody>
            @php $totalSks = 0; $totalMutu = 0; @endphp
            @foreach($khs->krs->details as $dtl)
            @php 
                $sks = $dtl->jadwal->matkul->sks;
                $mutu = $sks * ($dtl->bobot_nilai ?? 0);
                $totalSks += $sks; $totalMutu += $mutu;
            @endphp
            <tr>
                <td class="border border-black p-2 text-center">{{ $dtl->jadwal->matkul->kode_matkul }}</td>
                <td class="border border-black p-2">{{ $dtl->jadwal->matkul->nama_matkul }}</td>
                <td class="border border-black p-2 text-center">{{ $sks }}</td>
                <td class="border border-black p-2 text-center font-bold">{{ $dtl->nilai_huruf ?? '-' }}</td>
                <td class="border border-black p-2 text-center">{{ $mutu }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- KOTAK REKAPITULASI (TOTAL, IPS, IPK) -->
    <div class="border border-black p-4 mb-8 bg-gray-50 flex items-center justify-between font-bold text-sm">
        <div>
            <p>Total SKS Diambil : <span class="text-base">{{ $totalSks }} SKS</span></p>
            <p class="mt-1">Total Mutu : <span class="text-base">{{ $totalMutu }}</span></p>
        </div>
        <div class="flex gap-8 text-right">
            <div>
                <span class="text-gray-600 uppercase tracking-widest text-[10px] block mb-1">Indeks Prestasi Semester</span>
                <span class="text-3xl font-black text-black">{{ number_format($khs->ips_semester, 2) }}</span>
            </div>
            <div class="border-l border-gray-300 pl-8">
                <span class="text-gray-600 uppercase tracking-widest text-[10px] block mb-1">Indeks Prestasi Kumulatif</span>
                <span class="text-3xl font-black text-black">{{ number_format($khs->ipk_kumulatif, 2) }}</span>
            </div>
        </div>
    </div>

    <!-- Tanda Tangan & Barcode -->
    <div class="flex justify-between items-end text-center text-xs mt-10">
        <div class="w-24 flex flex-col items-center">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=80x80&data=KHS-{{ $khs->id }}-{{ $khs->krs->mahasiswa->nim }}" class="w-16 h-16 mb-2 border p-1">
            <p class="text-[9px] font-bold">Scan Validasi</p>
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
            <p class="mb-20">Ketua Program Studi,</p>
            @if($kaprodi)
                <p class="font-bold underline">{{ $kaprodi->dosen->nama_dosen }}</p><p>NIDN: {{ $kaprodi->dosen->nidn }}</p>
            @else
                <p class="font-bold text-red-600 italic">Belum Ditentukan</p><p>NIDN: -</p>
            @endif
        </div>

        <div class="w-48">
            <p class="mb-20">{{ $kampus->kota_kampus ?? 'Kota' }}, {{ date('d F Y') }}<br>Dosen Wali,</p>
            @if($doswal)
                <p class="font-bold underline">{{ $doswal->nama_dosen }}</p><p>NIDN: {{ $doswal->nidn }}</p>
            @else
                <p class="font-bold text-red-600 italic">Belum Ditentukan</p><p>NIDN: -</p>
            @endif
        </div>
    </div>
</div>