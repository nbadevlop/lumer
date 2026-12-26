<div>
    <div class="mb-6"><h2 class="text-2xl font-bold text-gray-800">Konfigurasi Master Akademik</h2></div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- KOLOM 1: SKALA NILAI -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="font-bold text-blue-900 border-b pb-2 mb-4">Master Skala Nilai & Bobot</h3>
            @if (session()->has('success_nilai')) <div class="bg-green-100 text-green-700 text-xs p-2 rounded mb-4 font-bold">{{ session('success_nilai') }}</div> @endif
            
            <form wire:submit.prevent="simpanNilai" class="grid grid-cols-4 gap-2 mb-6">
                <div>
                    <label class="text-[10px] font-bold text-gray-500 uppercase">Huruf</label>
                    <input type="text" wire:model="nilai_huruf" placeholder="Ex: A" class="w-full border-gray-300 rounded p-1.5 text-sm uppercase">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-gray-500 uppercase">Bobot</label>
                    <input type="number" step="0.1" wire:model="bobot" placeholder="Ex: 4.0" class="w-full border-gray-300 rounded p-1.5 text-sm">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-gray-500 uppercase">Batas Bawah</label>
                    <input type="number" step="0.1" wire:model="batas_bawah" placeholder="Ex: 80" class="w-full border-gray-300 rounded p-1.5 text-sm">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-gray-500 uppercase">Batas Atas</label>
                    <input type="number" step="0.1" wire:model="batas_atas" placeholder="Ex: 100" class="w-full border-gray-300 rounded p-1.5 text-sm">
                </div>
                <div class="col-span-4 mt-1">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-1.5 rounded text-xs font-bold w-full">{{ $nilai_id ? 'Update Nilai' : 'Tambah Nilai' }}</button>
                    @if($nilai_id) <button type="button" wire:click="reset('nilai_id', 'nilai_huruf', 'bobot', 'batas_bawah', 'batas_atas')" class="mt-1 bg-gray-300 text-gray-700 px-4 py-1.5 rounded text-xs font-bold w-full">Batal Edit</button> @endif
                </div>
            </form>

            <table class="min-w-full divide-y divide-gray-200 border">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-bold text-gray-500">Huruf</th>
                        <th class="px-3 py-2 text-center text-xs font-bold text-gray-500">Bobot</th>
                        <th class="px-3 py-2 text-center text-xs font-bold text-gray-500">Rentang Angka</th>
                        <th class="px-3 py-2 text-right text-xs font-bold text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($dataNilai as $dn)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 font-black text-blue-700">{{ $dn->nilai_huruf }}</td>
                        <td class="px-3 py-2 text-center text-sm font-bold">{{ $dn->bobot }}</td>
                        <td class="px-3 py-2 text-center text-xs">{{ $dn->batas_bawah }} - {{ $dn->batas_atas }}</td>
                        <td class="px-3 py-2 text-right space-x-1">
                            <button wire:click="editNilai({{ $dn->id }})" class="text-blue-600 hover:text-blue-800 text-xs font-bold">Edit</button>
                            <button wire:click="hapusNilai({{ $dn->id }})" class="text-red-600 hover:text-red-800 text-xs font-bold">Hapus</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- KOLOM 2: SKALA SKS -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
            <h3 class="font-bold text-blue-900 border-b pb-2 mb-4">Aturan Batas Maksimal SKS</h3>
            @if (session()->has('success_sks')) <div class="bg-green-100 text-green-700 text-xs p-2 rounded mb-4 font-bold">{{ session('success_sks') }}</div> @endif
            
            <form wire:submit.prevent="simpanSks" class="grid grid-cols-3 gap-2 mb-6">
                <div>
                    <label class="text-[10px] font-bold text-gray-500 uppercase">IPS Minimum</label>
                    <input type="number" step="0.01" wire:model="ips_min" placeholder="Ex: 3.00" class="w-full border-gray-300 rounded p-1.5 text-sm">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-gray-500 uppercase">IPS Maksimum</label>
                    <input type="number" step="0.01" wire:model="ips_max" placeholder="Ex: 4.00" class="w-full border-gray-300 rounded p-1.5 text-sm">
                </div>
                <div>
                    <label class="text-[10px] font-bold text-gray-500 uppercase">Max SKS</label>
                    <input type="number" wire:model="max_sks" placeholder="Ex: 24" class="w-full border-gray-300 rounded p-1.5 text-sm">
                </div>
                <div class="col-span-3 mt-1">
                    <button type="submit" class="bg-emerald-600 text-white px-4 py-1.5 rounded text-xs font-bold w-full">{{ $sks_id ? 'Update Aturan' : 'Tambah Aturan' }}</button>
                    @if($sks_id) <button type="button" wire:click="reset('sks_id', 'ips_min', 'ips_max', 'max_sks')" class="mt-1 bg-gray-300 text-gray-700 px-4 py-1.5 rounded text-xs font-bold w-full">Batal Edit</button> @endif
                </div>
            </form>

            <table class="min-w-full divide-y divide-gray-200 border">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-bold text-gray-500">Rentang IPS</th>
                        <th class="px-3 py-2 text-center text-xs font-bold text-gray-500">Batas Maksimal</th>
                        <th class="px-3 py-2 text-right text-xs font-bold text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($dataSks as $ds)
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 text-sm font-bold text-gray-700">{{ $ds->ips_min }} - {{ $ds->ips_max }}</td>
                        <td class="px-3 py-2 text-center font-black text-emerald-600">{{ $ds->max_sks }} SKS</td>
                        <td class="px-3 py-2 text-right space-x-1">
                            <button wire:click="editSks({{ $ds->id }})" class="text-blue-600 hover:text-blue-800 text-xs font-bold">Edit</button>
                            <button wire:click="hapusSks({{ $ds->id }})" class="text-red-600 hover:text-red-800 text-xs font-bold">Hapus</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>