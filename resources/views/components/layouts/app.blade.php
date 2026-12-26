<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SIAKAD LUMINAR' }}</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://datatables.net">

    <!-- Konfigurasi Font (Opsional, agar lebih elegan) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
    
    @livewireStyles
</head>
<body class="bg-gray-100 antialiased">

    {{ $slot }}

    @livewireScripts
</body>
</html>