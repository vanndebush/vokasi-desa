@php
    use App\Enums\StatusKelas;
    use App\Enums\StatusPendaftaran;
    $bisaDiubah = in_array($kelas->status, [StatusKelas::Draft, StatusKelas::Dibuka, StatusKelas::Ditutup], true);
    $langkahBerikut = [
        'draft' => [StatusKelas::Dibuka, 'Buka pendaftaran'],
        'dibuka' => [StatusKelas::Ditutup, 'Tutup pendaftaran'],
        'ditutup' => [StatusKelas::Berjalan, 'Mulai kelas'],
    ][$kelas->status->value] ?? null;
@endphp
<x-layout :judul="$kelas->nama">
    <div class="mb-4 flex flex-wrap items-center gap-2">
        <x-badge :warna="$kelas->status->warna()">{{ $kelas->status->label() }}</x-badge>
        <div class="ml-auto flex gap-2">
            @if ($bisaDiubah)
                <a class="tombol-garis" href="{{ route('admin.kelas.edit', $kelas) }}">Ubah data kelas</a>
            @endif
            @if ($langkahBerikut)
                <form method="POST" action="{{ route('admin.kelas.status', $kelas) }}"
                      onsubmit="return confirm('{{ $langkahBerikut[1] }}? Langkah ini tidak bisa dibatalkan.')">
                    @csrf
                    <input type="hidden" name="status" value="{{ $langkahBerikut[0]->value }}">
                    <button class="tombol">{{ $langkahBerikut[1] }}</button>
                </form>
            @elseif ($kelas->status === StatusKelas::Berjalan)
                <span class="text-sm text-slate-500">Kelas diselesaikan oleh instruktur melalui finalisasi.</span>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
        <div class="kartu"><div class="text-sm text-slate-500">Kuota</div><div class="text-2xl font-bold">{{ $kelas->kuota }}</div></div>
        <div class="kartu"><div class="text-sm text-slate-500">Diterima</div><div class="text-2xl font-bold">{{ $kelas->jumlahDiterima() }}</div></div>
        <div class="kartu"><div class="text-sm text-slate-500">Sisa kursi</div><div class="text-2xl font-bold">{{ $kelas->sisaKursi() }}</div></div>
        <div class="kartu">
            <div class="text-sm text-slate-500">Kursi DTSEN terisi</div>
            <div class="text-2xl font-bold">{{ $kelas->jumlahDtsenDiterima() }} / {{ $kelas->kursiCadangan() }}</div>
        </div>
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-3">
        <div class="kartu lg:col-span-2">
            <h2 class="mb-2 font-semibold">Informasi</h2>
            <dl class="grid grid-cols-2 gap-2 text-sm">
                <dt class="text-slate-500">Instruktur</dt><dd>{{ $kelas->instruktur->name }}</dd>
                <dt class="text-slate-500">Periode</dt><dd>{{ $kelas->tanggal_mulai->translatedFormat('d M Y') }} – {{ $kelas->tanggal_selesai->translatedFormat('d M Y') }}</dd>
                <dt class="text-slate-500">Lokasi</dt><dd>{{ $kelas->lokasi }}</dd>
            </dl>
            <p class="mt-3 text-sm text-slate-600">{{ $kelas->deskripsi }}</p>
        </div>
        <div class="kartu">
            <h2 class="mb-2 font-semibold">Riwayat status kelas</h2>
            <x-riwayat :riwayat="$kelas->riwayatStatus" />
        </div>
    </div>

    <div class="kartu mt-4">
        <h2 class="mb-2 font-semibold">Pertemuan ({{ $kelas->pertemuan->count() }})</h2>
        <table class="tabel">
            <thead><tr><th>#</th><th>Tanggal</th><th>Jam</th><th>Topik</th><th></th></tr></thead>
            <tbody>
                @forelse ($kelas->pertemuan as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->tanggal->translatedFormat('l, d M Y') }}</td>
                        <td>{{ $p->jam() }}</td>
                        <td>{{ $p->topik }}</td>
                        <td class="text-right">
                            @if ($bisaDiubah)
                                <form method="POST" action="{{ route('admin.pertemuan.destroy', $p) }}" onsubmit="return confirm('Hapus pertemuan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="text-sm text-red-600">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-slate-500">Belum ada pertemuan.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if ($bisaDiubah)
            <form method="POST" action="{{ route('admin.pertemuan.store', $kelas) }}" class="mt-4 grid gap-2 md:grid-cols-5">
                @csrf
                <input class="input" type="date" name="tanggal" value="{{ old('tanggal') }}" required>
                <input class="input" type="time" name="jam_mulai" value="{{ old('jam_mulai', '09:00') }}" required>
                <input class="input" type="time" name="jam_selesai" value="{{ old('jam_selesai', '12:00') }}" required>
                <input class="input" name="topik" placeholder="Topik" value="{{ old('topik') }}" required>
                <button class="tombol">+ Tambah pertemuan</button>
            </form>
        @endif
    </div>

    <div class="kartu mt-4 overflow-x-auto">
        <h2 class="mb-2 font-semibold">Pendaftar (urut skor prioritas)</h2>
        <table class="tabel">
            <thead><tr><th>No.</th><th>Nama</th><th>DTSEN</th><th>NEET</th><th>Skor</th><th>Status</th><th></th></tr></thead>
            <tbody>
                @forelse ($kelas->pendaftaran as $d)
                    <tr>
                        <td>{{ $d->nomor }}</td>
                        <td>{{ $d->peserta->name }}</td>
                        <td>{{ $d->is_dtsen ? 'Ya' : 'Tidak' }}</td>
                        <td>{{ $d->isNeet() ? 'Ya' : 'Tidak' }}</td>
                        <td class="font-semibold">{{ $d->skor_prioritas }}</td>
                        <td><x-badge :warna="$d->status->warna()">{{ $d->status->label() }}</x-badge></td>
                        <td><a class="text-sm font-semibold text-indigo-700" href="{{ route('admin.pendaftaran.show', $d) }}">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-slate-500">Belum ada pendaftar.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout>