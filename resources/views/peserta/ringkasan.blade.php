@php use App\Enums\StatusPendaftaran; use App\Enums\StatusKehadiran; @endphp
<x-layout judul="Ringkasan">
    @if (! $terbaru)
        <div class="kartu">
            <p class="mb-3">Anda belum mendaftar kelas pelatihan.</p>
            <a class="tombol" href="{{ route('peserta.kelas.index') }}">Jelajahi kelas yang dibuka</a>
        </div>
    @else
        @php $kelas = $terbaru->kelas; $sudahDiterima = in_array($terbaru->status, [StatusPendaftaran::Diterima, StatusPendaftaran::Lulus, StatusPendaftaran::TidakLulus], true); @endphp
        <div class="kartu">
            <div class="flex flex-wrap items-center gap-2">
                <h2 class="font-semibold">{{ $kelas->nama }}</h2>
                <x-badge :warna="$terbaru->status->warna()">{{ $terbaru->status->label() }}</x-badge>
            </div>
            <p class="mt-1 text-sm text-slate-500">{{ $terbaru->nomor }} · dikirim {{ $terbaru->created_at->translatedFormat('d M Y') }} · instruktur {{ $kelas->instruktur->name }} · {{ $kelas->lokasi }}</p>
            @if ($terbaru->status === StatusPendaftaran::Menunggu)
                <p class="mt-3 text-sm">Pendaftaran Anda sedang menunggu keputusan admin.</p>
            @elseif ($terbaru->status === StatusPendaftaran::Ditolak)
                <p class="mt-3 text-sm">Alasan: {{ $terbaru->alasan_penolakan }}</p>
                <a class="tombol mt-3" href="{{ route('peserta.kelas.index') }}">Cari kelas lain</a>
            @endif
        </div>

        @if ($sudahDiterima)
            <div class="mt-4 grid gap-4 lg:grid-cols-3">
                <div class="kartu lg:col-span-2">
                    <h2 class="mb-2 font-semibold">Jadwal dan kehadiran</h2>
                    <table class="tabel">
                        <thead><tr><th>#</th><th>Tanggal</th><th>Topik</th><th>Kehadiran</th></tr></thead>
                        <tbody>
                            @foreach ($kelas->pertemuan as $p)
                                @php $k = $terbaru->kehadiran->firstWhere('pertemuan_id', $p->id); @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $p->tanggal->translatedFormat('D, d M Y') }} · {{ $p->jam() }}</td>
                                    <td>{{ $p->topik }}</td>
                                    <td>
                                        @if ($k) <x-badge :warna="$k->status->warna()">{{ $k->status->label() }}</x-badge>
                                        @else <span class="text-xs text-slate-400">{{ $p->sudahLewat() ? 'Belum dicatat' : 'Akan datang' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="kartu">
                    <h2 class="mb-2 font-semibold">Hasil</h2>
                    <dl class="grid grid-cols-2 gap-2 text-sm">
                        <dt class="text-slate-500">Kehadiran</dt>
                        <dd>{{ $terbaru->kehadiran->where('status', StatusKehadiran::Hadir)->count() }} dari {{ $kelas->pertemuan->count() }} ({{ $evaluasi->persentaseHadir($terbaru) }}%)</dd>
                        <dt class="text-slate-500">Nilai tugas</dt><dd>{{ $terbaru->hasil?->nilai_tugas ?? '—' }}</dd>
                        <dt class="text-slate-500">Nilai praktik</dt><dd>{{ $terbaru->hasil?->nilai_praktik ?? '—' }}</dd>
                        <dt class="text-slate-500">Nilai akhir</dt><dd>{{ $terbaru->hasil?->nilai_akhir ?? 'Setelah finalisasi' }}</dd>
                        @if ($terbaru->hasil?->nomor_sertifikat)
                            <dt class="text-slate-500">No. sertifikat</dt><dd class="font-semibold">{{ $terbaru->hasil->nomor_sertifikat }}</dd>
                        @endif
                    </dl>
                    <p class="mt-3 text-xs text-slate-500">Syarat lulus: hadir ≥ {{ config('vokasi.min_persen_hadir') }}% (hanya status "hadir" yang dihitung) dan nilai akhir ≥ {{ config('vokasi.min_nilai_akhir') }}.</p>
                </div>
            </div>
        @endif
    @endif
</x-layout>