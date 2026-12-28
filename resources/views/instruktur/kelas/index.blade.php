<x-layout judul="Kelas saya">
    <div class="grid gap-4 md:grid-cols-2">
        @forelse ($kelas as $k)
            <a href="{{ route('instruktur.kelas.show', $k) }}" class="kartu block hover:border-indigo-300">
                <div class="mb-1 flex items-center justify-between">
                    <span class="font-semibold">{{ $k->nama }}</span>
                    <x-badge :warna="$k->status->warna()">{{ $k->status->label() }}</x-badge>
                </div>
                <div class="text-sm text-slate-500">
                    {{ $k->tanggal_mulai->translatedFormat('d M Y') }} – {{ $k->tanggal_selesai->translatedFormat('d M Y') }}
                    · {{ $k->pertemuan_count }} pertemuan · {{ $k->jumlahDiterima() }} peserta
                </div>
            </a>
        @empty
            <p class="text-slate-500">Anda belum mengampu kelas.</p>
        @endforelse
    </div>
</x-layout>