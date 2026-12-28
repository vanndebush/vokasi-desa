@props(['judul'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }} · Vokasi Desa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-50 p-4 text-slate-800">
    <div class="w-full max-w-md">
        <div class="mb-6 text-center">
            <div class="text-2xl font-bold text-indigo-700">Vokasi Desa</div>
            <div class="text-sm text-slate-500">Pendaftaran, presensi, dan kelulusan pelatihan keterampilan pemuda desa</div>
        </div>
        <div class="kartu">
            <h1 class="mb-4 text-xl font-bold">{{ $judul }}</h1>
            <x-pesan />
            {{ $slot }}
        </div>
    </div>
    </html>
</body>