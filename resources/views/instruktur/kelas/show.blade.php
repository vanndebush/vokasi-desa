@php use App\Enums\StatusKelas; use App\Enums\StatusKehadiran; $berjalan = $kelas->status === StatusKelas::Berjalan; @endphp
<x-layout :judul="$kelas->nama">
    <div class="mb-4 flex items-center gap-2">
        <x-badge :warna="$kelas->status->warna()">{{ $kelas->status->label() }}</x-badge>
        <span class="text-sm text-slate-500">Lulus jika hadir ≥ {{ config('vokasi.min_persen_hadir') }}% dan rata-rata (tugas + praktik) ≥ {{ config('vokasi.min_nilai_akhir') }}.</span>
    </div>

    <div class="kartu">
        <h2 class="mb-2 font-semibold">Pertemuan</h2>
        <table class="tabel">
            <thead><tr><th>#</th><th>Tanggal</th><th>Topik</th><th>Presensi tercatat</th><th></th></tr></thead>
            <tbody>
                @foreach ($kelas->pertemuan as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $p->tanggal->translatedFormat('D, d M Y') }} · {{ $p->jam() }}</td>
                        <td>{{ $p->topik }}</td>
                        <td>{{ $p->kehadiran->count() }} / {{ $peserta->count() }}</td>
                        <td class="text-right">
                            @if ($berjalan && $p->sudahLewat())
                                <a class="tombol-garis" href="{{ route('instruktur.presensi.edit', $p) }}">Presensi</a>
                            @elseif ($berjalan)
                                <span class="text-xs text-slate-400">Belum berlangsung</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="kartu mt-4 overflow-x-auto">
        <h2 class="mb-2 font-semibold">Peserta dan nilai</h2>
        <table class="tabel">
            <thead><tr><th>Peserta</th><th>Hadir</th><th>Nilai tugas</th><th>Nilai praktik</th><th>Hasil</th></tr></thead>
            <tbody>
                @forelse ($peserta as $d)
                    <tr>
                        <td>{{ $d->peserta->name }}<div class="text-xs text-slate-500">{{ $d->nomor }}</div></td>
                        <td>
                            {{ $d->kehadiran->where('status', StatusKehadiran::Hadir)->count() }} / {{ $kelas->pertemuan->count() }}
                            <div class="text-xs text-slate-500">{{ $evaluasi->persentaseHadir($d) }}%</div>
                        </td>
                        @if ($berjalan)
                            {{-- Satu form per baris; input di dua kolom terhubung lewat atribut form="..." --}}
                            <td><input form="nilai-{{ $d->id }}" class="input w-20" type="number" name="nilai_tugas" min="0" max="100" value="{{ $d->hasil?->nilai_tugas }}" required></td>
                            <td>
                                <form id="nilai-{{ $d->id }}" method="POST" action="{{ route('instruktur.nilai.update', $d) }}" class="flex gap-2">
                                    @csrf
                                    <input class="input w-20" type="number" name="nilai_praktik" min="0" max="100" value="{{ $d->hasil?->nilai_praktik }}" required>
                                    <button class="tombol-garis">Simpan</button>
                                </form>
                            </td>
                            <td class="text-slate-400">Setelah finalisasi</td>
                        @else
                            <td>{{ $d->hasil?->nilai_tugas ?? '—' }}</td>
                            <td>{{ $d->hasil?->nilai_praktik ?? '—' }}</td>
                            <td>
                                <x-badge :warna="$d->status->warna()">{{ $d->status->label() }}</x-badge>
                                @if ($d->hasil?->nilai_akhir !== null)
                                    <div class="text-xs text-slate-500">Nilai akhir {{ $d->hasil->nilai_akhir }}</div>
                                @endif
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-slate-500">Belum ada peserta diterima.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($berjalan)
        <div class="kartu mt-4">
            <h2 class="mb-2 font-semibold">Finalisasi kelas</h2>
            @if ($kekurangan)
                <p class="mb-2 text-sm text-slate-600">Masih ada yang belum lengkap:</p>
                <ul class="mb-3 list-inside list-disc text-sm text-amber-700">
                    @foreach ($kekurangan as $k) <li>{{ $k }}</li> @endforeach
                </ul>
            @else
                <p class="mb-3 text-sm text-slate-600">Semua presensi dan nilai lengkap. Finalisasi akan menetapkan kelulusan dan mengunci data.</p>
            @endif
            <form method="POST" action="{{ route('instruktur.kelas.finalisasi', $kelas) }}" onsubmit="return confirm('Finalisasi kelas? Data akan dikunci.')">
                @csrf
                <button class="tombol">Finalisasi kelas</button>
            </form>
        </div>
    @endif
</x-layout>