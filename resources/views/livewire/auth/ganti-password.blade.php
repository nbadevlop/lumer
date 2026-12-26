<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-900 to-gray-900 px-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8">
        
        <!-- Header & Ikon Keamanan -->
        <div class="text-center mb-8">
            <div class="mx-auto h-16 w-16 bg-yellow-100 rounded-full flex items-center justify-center mb-4">
                <svg class="h-8 w-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">Keamanan Akun</h2>
            <p class="text-sm text-gray-500 mt-2">Demi keamanan sistem, Anda diwajibkan mengubah password default (bawaan) sebelum mengakses Dashboard.</p>
        </div>

        <!-- Form Ubah Password -->
        <form wire:submit.prevent="updatePassword" class="space-y-6">
            
            <!-- Input Password Baru -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password Baru</label>
                <input type="password" id="password" wire:model.defer="password" 
                    class="mt-1 block w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 transition duration-150" 
                    placeholder="Minimal 8 karakter">
                @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Input Konfirmasi Password -->
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Ulangi Password Baru</label>
                <input type="password" id="password_confirmation" wire:model.defer="password_confirmation" 
                    class="mt-1 block w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 transition duration-150" 
                    placeholder="Ketik ulang password baru Anda">
            </div>

            <!-- Tombol Simpan -->
            <button type="submit" 
                class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
                <span wire:loading.remove wire:target="updatePassword">Simpan & Lanjutkan</span>
                <span wire:loading wire:target="updatePassword">Menyimpan...</span>
            </button>
        </form>

    </div>
</div>