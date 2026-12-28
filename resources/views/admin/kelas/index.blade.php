<x-layout judul="Kelas pelatihan">
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.kelas.create') }}" class="tombol">+ Buat kelas</a>
    </div>
    <div class="kartu overflow-x-auto p-0">
        <table class="tabel">
            <thead>
                <tr><th>Kelas</th><th>Instruktur</th><th>Periode</th><th>Diterima / kuota</th><th>Menunggu</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse ($kelas as $k)
                    <tr>
                        <td><a class="font-semibold text-indigo-700" href="{{ route('admin.kelas.show', $k) }}">{{ $k->nama }}</a></td>
                        <td>{{ $k->instruktur->name }}</td>
                        <td>{{ $k->tanggal_mulai->translatedFormat('d M Y') }} – {{ $k->tanggal_selesai->translatedFormat('d M Y') }}</td>
                        <td>{{ $k->jumlahDiterima() }} / {{ $k->kuota }}</td>
                        <td>{{ $k->jumlah_menunggu }}</td>
                        <td><x-badge :warna="$k->status->warna()">{{ $k->status->label() }}</x-badge></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-slate-500">Belum ada kelas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout>