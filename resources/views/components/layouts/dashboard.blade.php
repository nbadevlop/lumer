<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Dashboard | SIAKAD LUMINAR' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://datatables.net">
@stack('styles')
    @livewireStyles
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden antialiased font-sans">

    <!-- Memanggil Komponen Sidebar -->
    <livewire:layouts.sidebar />

    <!-- Area Konten Utama -->
    <div class="flex-1 flex flex-col overflow-hidden">
        
        <!-- Navbar Atas -->
        <header class="bg-white shadow-sm border-b h-16 flex items-center justify-between px-6">
            <h2 class="text-xl font-bold text-gray-800">{{ $title ?? 'Dashboard' }}</h2>
            <div class="flex items-center gap-3">
                <span class="text-sm font-semibold text-gray-700">
                    {{ auth()->user()->email }} <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">{{ auth()->user()->role }}</span>
                </span>
            </div>
        </header>

        <!-- Slot Konten Berubah-ubah -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>
