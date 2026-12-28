@props(['judul' => 'Vokasi Desa'])
@php
    use App\Enums\Peran;
    $user = auth()->user();
    $menu = match ($user?->peran) {
        Peran::Admin => [
            ['admin.kelas.index', 'admin.kelas.*', 'Kelas pelatihan'],
            ['admin.pendaftaran.index', 'admin.pendaftaran.*', 'Pendaftaran'],
            ['admin.instruktur.index', 'admin.instruktur.*', 'Instruktur'],
        ],
        Peran::Instruktur => [
            ['instruktur.kelas.index', 'instruktur.*', 'Kelas saya'],
        ],
        Peran::Peserta => [
            ['peserta.ringkasan', 'peserta.ringkasan', 'Ringkasan'],
            ['peserta.kelas.index', 'peserta.kelas.*', 'Jelajahi kelas'],
            ['peserta.pendaftaran.index', 'peserta.pendaftaran.*', 'Riwayat pendaftaran'],
        ],
        default => [],
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $judul }} · Vokasi Desa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-6 gap-y-2 px-4 py-3">
            <a href="{{ route('beranda') }}" class="text-lg font-bold text-indigo-700">Vokasi Desa</a>
            <nav class="flex flex-wrap gap-1">
                @foreach ($menu as [$rute, $pola, $teks])
                    <a href="{{ route($rute) }}" class="rounded-lg px-3 py-1.5 text-sm font-medium {{ request()->routeIs($pola) ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">{{ $teks }}</a>
                @endforeach
            </nav>
            <div class="ml-auto flex items-center gap-3 text-sm">
                <span class="text-slate-600">{{ $user->name }} <x-badge>{{ $user->peran->label() }}</x-badge></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-slate-500 hover:text-slate-800">Keluar</button>
                </form>
            </div>
        </div>
    </header>
    <main class="mx-auto max-w-6xl px-4 py-6">
        <h1 class="mb-4 text-2xl font-bold">{{ $judul }}</h1>
        <x-pesan />
        {{ $slot }}
    </main>
</body>
</html>