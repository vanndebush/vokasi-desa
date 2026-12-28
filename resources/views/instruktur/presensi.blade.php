@php use App\Enums\StatusKehadiran; use App\Enums\StatusKelas; @endphp
<x-layout :judul="'Presensi · '.$kelas->nama">
    <p class="mb-4 text-sm text-slate-600">
        {{ $pertemuan->tanggal->translatedFormat('l, d M Y') }} · {{ $pertemuan->jam() }} · {{ $pertemuan->topik }}
        · <a class="text-indigo-700" href="{{ route('instruktur.kelas.show', $kelas) }}">Kembali ke kelas</a>
    </p>

    {{-- data-presensi-offline: diambil alih oleh resources/js/presensi-offline.js --}}
    <form method="POST" action="{{ route('instruktur.presensi.update', $pertemuan) }}" class="kartu" data-presensi-offline>
        @csrf
        <div class="mb-3 flex items-center justify-between">
            <span class="text-sm" data-status-jaringan>Memeriksa koneksi…</span>
            <button type="button" class="tombol-garis" data-tandai-semua>Tandai semua hadir</button>
        </div>
        <table class="tabel">
            <thead><tr><th>Peserta</th><th>Status</th></tr></thead>
            <tbody>
                @foreach ($peserta as $d)
                    <tr>
                        <td>{{ $d->peserta->name }} <span class="text-xs text-slate-500">{{ $d->nomor }}</span></td>
                        <td>
                            <input type="hidden" name="kehadiran[{{ $loop->index }}][pendaftaran_id]" value="{{ $d->id }}">
                            <select class="input w-40" name="kehadiran[{{ $loop->index }}][status]">
                                @foreach (StatusKehadiran::cases() as $s)
                                    <option value="{{ $s->value }}" @selected(($tercatat[$d->id] ?? null)?->value === $s->value)>{{ $s->label() }}</option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-4 flex items-center gap-3">
            <button class="tombol" @disabled($kelas->status !== StatusKelas::Berjalan)>Simpan presensi</button>
            <span class="text-sm" data-pesan-simpan></span>
        </div>
        <p class="mt-3 text-xs text-slate-500">Jika koneksi terputus, presensi disimpan di perangkat ini dan dikirim otomatis saat koneksi kembali. Halaman ini harus sudah terbuka sebelum koneksi terputus.
        </p>
    </form>
</x-layout>