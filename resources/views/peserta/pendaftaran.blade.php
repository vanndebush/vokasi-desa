<x-layout judul="Riwayat pendaftaran">
    <div class="kartu overflow-x-auto p-0">
        <table class="tabel">
            <thead><tr><th>No.</th><th>Kelas</th><th>Tanggal daftar</th><th>Skor prioritas</th><th>Status</th><th>Keterangan</th></tr></thead>
            <tbody>
                @forelse ($pendaftaran as $d)
                    <tr>
                        <td>{{ $d->nomor }}</td>
                        <td>{{ $d->kelas->nama }}</td>
                        <td>{{ $d->created_at->translatedFormat('d M Y') }}</td>
                        <td>{{ $d->skor_prioritas }}</td>
                        <td><x-badge :warna="$d->status->warna()">{{ $d->status->label() }}</x-badge></td>
                        <td class="text-sm text-slate-600">{{ $d->alasan_penolakan ?? $d->hasil?->nomor_sertifikat }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-slate-500">Belum ada pendaftaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout>