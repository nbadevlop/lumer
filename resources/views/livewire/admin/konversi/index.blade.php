<div>
    <div class="mb-6 flex justify-between items-end">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Manajemen Konversi Nilai</h2>
            <p class="text-gray-500 text-sm mt-1">Khusus Mahasiswa Jalur Transfer</p>
        </div>
        <div class="flex gap-2">
            <select wire:model.live="filterStatus" class="border-gray-300 rounded-lg text-sm">
                <option value="">Semua Status</option>
                <option value="Belum">Belum Divalidasi</option>
                <option value="Selesai">Selesai</option>
            </select>
            <input type="text" wire:model.live="search" placeholder="Cari NIM / Nama..." class="border-gray-300 rounded-lg text-sm w-64">
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">NIM / Nama</th>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Prodi & Kampus Asal</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-gray-500 uppercase">Status Konversi</th>
                    <th class="px-5 py-3 text-right text-xs font-bold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($mahasiswa as $mhs)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">
                        <div class="font-bold text-gray-900">{{ $mhs->nama_lengkap }}</div>
                        <div class="text-xs text-gray-500">{{ $mhs->nim }}</div>
                    </td>
                    <td class="px-5 py-3 text-sm text-gray-700">
                        {{ $mhs->prodi->nama_prodi ?? '-' }}<br>
                        <span class="text-xs text-gray-500">Ex: {{ $mhs->kampus_asal }}</span>
                    </td>
                    <td class="px-5 py-3 text-center">
                        <span class="px-2 py-1 text-xs font-bold rounded {{ $mhs->status_konversi === 'Selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                            {{ $mhs->status_konversi }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-right">
                        <a href="/admin/konversi/input/{{ $mhs->nim }}" wire:navigate class="bg-blue-600 text-white px-4 py-2 rounded text-xs font-bold hover:bg-blue-700 transition">
                            Proses Data
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>