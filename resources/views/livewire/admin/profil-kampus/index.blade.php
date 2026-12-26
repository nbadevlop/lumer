<div>
    <div class="mb-6"><h2 class="text-2xl font-bold text-gray-800">Profil & Identitas Kampus</h2></div>
    @if (session()->has('success')) <div class="bg-green-100 text-green-700 p-3 rounded mb-4 font-bold border border-green-300">{{ session('success') }}</div> @endif

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
        <form wire:submit.prevent="simpan" class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700">Nama Kampus</label>
                <input type="text" wire:model="nama_kampus" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500">
                @error('nama_kampus') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Kota Domisili (Untuk KTM)</label>
                <input type="text" wire:model="kota_kampus" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500" placeholder="Contoh: Surabaya">
                @error('kota_kampus') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Alamat Lengkap</label>
                <textarea wire:model="alamat" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500"></textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Website & Email</label>
                <div class="flex gap-2 mt-1">
                    <input type="text" wire:model="website" class="w-1/2 border border-gray-300 rounded-lg p-2.5" placeholder="Website">
                    <input type="email" wire:model="email_kampus" class="w-1/2 border border-gray-300 rounded-lg p-2.5" placeholder="Email">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">SK Pendirian</label>
                <input type="text" wire:model="sk_pendirian" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500">
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Logo Kampus (Maks 2MB)</label>
                <input type="file" wire:model="logo" class="mt-1 block w-full border border-gray-300 rounded-lg p-2">
                <div wire:loading wire:target="logo" class="text-sm text-blue-600 mt-1">Mengunggah logo...</div>
                @if($logo) <img src="{{ $logo->temporaryUrl() }}" class="h-20 mt-2 rounded border">
                @elseif($logo_lama) <img src="{{ Storage::url($logo_lama) }}" class="h-20 mt-2 rounded border"> @endif
            </div>
            <div class="md:col-span-2 flex justify-end">
                <button type="submit" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg font-bold shadow-sm hover:bg-blue-700">Simpan Profil Kampus</button>
            </div>
        </form>
    </div>
</div>