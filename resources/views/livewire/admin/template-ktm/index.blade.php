<div>
    <div class="mb-6"><h2 class="text-2xl font-bold text-gray-800">Master Template KTM</h2></div>
    @if (session()->has('success')) <div class="bg-green-100 text-green-700 p-3 rounded mb-4 font-bold border border-green-300">{{ session('success') }}</div> @endif

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 mb-8">
        <form wire:submit.prevent="simpan" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Tahun Angkatan</label>
                <input type="number" wire:model="tahun_angkatan" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5" placeholder="Contoh: 2026">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Blanko Depan (Desain ID)</label>
                <input type="file" wire:model="blanko_depan" class="mt-1 block w-full border border-gray-300 rounded-lg p-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Blanko Belakang (Tata Tertib)</label>
                <input type="file" wire:model="blanko_belakang" class="mt-1 block w-full border border-gray-300 rounded-lg p-2">
            </div>
            <div class="md:col-span-3 flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg font-bold hover:bg-blue-700">Upload Template Baru</button>
            </div>
        </form>
    </div>

    <!-- Tabel Template -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-bold text-gray-500 uppercase">Angkatan</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-gray-500 uppercase">Blanko Depan</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-gray-500 uppercase">Blanko Belakang</th>
                    <th class="px-5 py-3 text-center text-xs font-bold text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($templates as $tmpl)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-bold text-gray-800">{{ $tmpl->tahun_angkatan }}</td>
                    <td class="px-5 py-3 text-center"><img src="{{ Storage::url($tmpl->blanko_depan_path) }}" class="h-12 mx-auto rounded border"></td>
                    <td class="px-5 py-3 text-center"><img src="{{ Storage::url($tmpl->blanko_belakang_path) }}" class="h-12 mx-auto rounded border"></td>
                    <td class="px-5 py-3 text-center">
                        <span class="{{ $tmpl->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-500' }} px-3 py-1 rounded-full text-xs font-bold">
                            {{ $tmpl->is_active ? 'Aktif' : 'Non-Aktif' }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>