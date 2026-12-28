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
    <header class="relative border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center gap-6 px-4 py-3">
            <a href="{{ route('beranda') }}" class="text-lg font-bold text-indigo-700">Vokasi Desa</a>

            {{-- Layar lebar (≥ 768 px): menu tampil berjajar. --}}
            <nav class="hidden gap-1 md:flex">
                @foreach ($menu as [$rute, $pola, $teks])
                    <a href="{{ route($rute) }}" class="rounded-lg px-3 py-1.5 text-sm font-medium {{ request()->routeIs($pola) ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">{{ $teks }}</a>
                @endforeach
            </nav>
            <div class="ml-auto hidden items-center gap-3 text-sm md:flex">
                <span class="text-slate-600">{{ $user->name }} <x-badge>{{ $user->peran->label() }}</x-badge></span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-slate-500 hover:text-slate-800">Keluar</button>
                </form>
            </div>

            {{-- Layar HP: menu burger memakai <details>, jadi tetap jalan tanpa JavaScript. --}}
            <details class="group ml-auto md:hidden">
                <summary class="flex cursor-pointer list-none items-center rounded-lg p-2 text-slate-700 hover:bg-slate-100 [&::-webkit-details-marker]:hidden" aria-label="Buka menu">
                    <svg class="h-6 w-6 group-open:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg class="hidden h-6 w-6 group-open:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </summary>
                <div class="absolute inset-x-0 top-full z-20 border-b border-slate-200 bg-white px-4 pb-4 shadow-md">
                    <div class="border-b border-slate-100 py-3 text-sm text-slate-600">
                        {{ $user->name }} <x-badge>{{ $user->peran->label() }}</x-badge>
                    </div>
                    <nav class="flex flex-col gap-1 py-2">
                        @foreach ($menu as [$rute, $pola, $teks])
                            <a href="{{ route($rute) }}" class="rounded-lg px-3 py-2 font-medium {{ request()->routeIs($pola) ? 'bg-indigo-50 text-indigo-700' : 'text-slate-700 hover:bg-slate-100' }}">{{ $teks }}</a>
                        @endforeach
                    </nav>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full rounded-lg px-3 py-2 text-left font-medium text-red-600 hover:bg-red-50">Keluar</button>
                    </form>
                </div>
            </details>
        </div>
    </header>
    <main class="mx-auto max-w-6xl px-4 py-6">
        <h1 class="mb-4 text-2xl font-bold">{{ $judul }}</h1>
        <x-pesan />
        {{ $slot }}
    </main>
</body>
</html>