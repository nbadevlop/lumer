<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Cetak Dokumen' }}</title>
    
    <!-- Menggunakan CDN agar tidak perlu Node.js / Vite -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        body { background-color: white; color: black; font-family: 'Times New Roman', Times, serif; }
        @media print {
            @page { margin: 1cm; }
            .no-print { display: none !important; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body class="antialiased text-gray-900 bg-white">
    {{ $slot }}
</body>
</html>