<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-900 to-gray-900 px-4">
    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl p-8">
        
        <!-- Logo & Header -->
        <div class="text-center mb-8">
            <div class="mx-auto h-16 w-16 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0v6m0-6l-9 5-9-5"></path>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800">SIAKAD LUMINAR</h2>
            <p class="text-sm text-gray-500 mt-1">Sistem Informasi Akademik Terpadu</p>
        </div>

        <!-- Form Login (Menggunakan wire:submit untuk SPA) -->
        <form wire:submit.prevent="authenticate" class="space-y-6">
            
            <!-- Input Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email Institusi</label>
                <input type="email" id="email" wire:model.defer="email" 
                    class="mt-1 block w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 transition duration-150" 
                    placeholder="nama@kampus.ac.id">
                @error('email') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Input Password -->
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <input type="password" id="password" wire:model.defer="password" 
                    class="mt-1 block w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-blue-500 focus:border-blue-500 transition duration-150" 
                    placeholder="••••••••">
                @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
            </div>

            <!-- Tombol Login dengan Efek Loading -->
            <button type="submit" 
                class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
                <span wire:loading.remove wire:target="authenticate">Masuk Sistem</span>
                <span wire:loading wire:target="authenticate">Memverifikasi...</span>
            </button>
        </form>

        <!-- Footer Bantuan -->
        <div class="mt-6 text-center">
            <p class="text-xs text-gray-400">Hubungi Administrator IT jika Anda mengalami kendala login atau lupa kredensial.</p>
        </div>
    </div>
</div>