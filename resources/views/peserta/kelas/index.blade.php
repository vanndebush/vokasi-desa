<x-layout judul="Jelajahi kelas">
    <div class="grid gap-4 md:grid-cols-2">
        @forelse ($kelas as $k)
            <a href="{{ route('peserta.kelas.show', $k) }}" class="kartu block hover:border-indigo-300">
                <div class="font-semibold">{{ $k->nama }}</div>
                <p class="mt-1 line-clamp-2 text-sm text-slate-600">{{ $k->deskripsi }}</p>
                <div class="mt-2 text-sm text-slate-500">
                    Mulai {{ $k->tanggal_mulai->translatedFormat('d M Y') }} · {{ $k->instruktur->name }} · sisa {{ $k->sisaKursi() }} kursi
                </div>
            </a>
        @empty
            <p class="text-slate-500">Belum ada kelas yang membuka pendaftaran.</p>
        @endforelse
    </div>
</x-layout>